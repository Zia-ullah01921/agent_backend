<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Call;
use App\Models\Caller;
use App\Models\Ticket;
use App\Models\Transcript;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Webhook controller – called by Twilio / Vapi.ai when calls happen.
 *
 * Twilio → POST /api/webhook/call/start      (call starts)
 * Twilio → POST /api/webhook/call/end        (call ends)
 * Vapi   → POST /api/webhook/transcript      (live transcript chunk)
 */
class InboundCallController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // 1. CALL START  –  ek naya call aaya
    //    Twilio ya Vapi yahan POST karta hai jab phone ring hota hai
    // ─────────────────────────────────────────────────────────────────
    public function callStart(Request $request): JsonResponse
    {
        $request->validate([
            'phone_number' => 'required|string',          // caller ka number
            'session_id'   => 'nullable|string|max:100',  // Twilio CallSid / Vapi call id
            'call_type'    => 'nullable|string|max:50',   // complaint / inquiry / emergency
            'location'     => 'nullable|string|max:200',  // GPS ya city
            'language'     => 'nullable|string|max:50',   // Urdu / Punjabi etc.
        ]);

        // Caller dhundo ya naya banao
        $caller = Caller::firstOrCreate(
            ['phone_number' => $request->phone_number],
            [
                'name'               => 'Unknown Caller',
                'preferred_language' => $request->input('language', 'Urdu'),
                'last_location'      => $request->input('location', 'Unknown'),
            ]
        );

        // Location update karo agar mili
        if ($request->filled('location')) {
            $caller->update(['last_location' => $request->location]);
        }

        // Naya call record banao (ya existing return karo agar same session)
        $call = Call::firstOrCreate(
            ['session_id' => $request->input('session_id', 'sess_' . Str::random(10))],
            [
                'caller_id'  => $caller->id,
                'status'     => 'active',
                'call_type'  => $request->input('call_type', 'complaint'),
                'started_at' => now(),
                'ended_at'   => null,
            ]
        );

        return response()->json([
            'message'   => 'Call started',
            'call_id'   => $call->id,
            'caller_id' => $caller->id,
            'call'      => $call->load('caller'),
        ], 201);
    }

    // ─────────────────────────────────────────────────────────────────
    // 2. CALL END  –  call khatam hua
    // ─────────────────────────────────────────────────────────────────
    public function callEnd(Request $request): JsonResponse
    {
        $request->validate([
            'session_id' => 'required|string',
            'status'     => 'nullable|in:completed,dropped,transferred',
            'call_type'  => 'nullable|string|max:50',
        ]);

        $call = Call::where('session_id', $request->session_id)->firstOrFail();

        $call->update([
            'status'    => $request->input('status', 'completed'),
            'ended_at'  => now(),
            'call_type' => $request->input('call_type', $call->call_type),
        ]);

        return response()->json([
            'message' => 'Call ended',
            'call'    => $call->load('caller'),
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // 3. TRANSCRIPT  –  AI agent ka real-time transcript
    //    Vapi ya Twilio Media Streams yahan bhejta hai
    // ─────────────────────────────────────────────────────────────────
    public function transcript(Request $request): JsonResponse
    {
        $request->validate([
            'session_id'      => 'required|string',
            'speaker_type'    => 'required|in:caller,agent,bot',
            'text_content'    => 'required|string',
            'sentiment_score' => 'nullable|numeric|min:-1|max:1',
            'audio_url'       => 'nullable|string|max:300',
        ]);

        $call = Call::where('session_id', $request->session_id)->firstOrFail();

        $transcript = Transcript::create([
            'call_id'         => $call->id,
            'speaker_type'    => $request->speaker_type,
            'text_content'    => $request->text_content,
            'sentiment_score' => $request->input('sentiment_score', 0),
            'audio_url'       => $request->input('audio_url', ''),
        ]);

        return response()->json([
            'message'    => 'Transcript saved',
            'transcript' => $transcript,
        ], 201);
    }

    // ─────────────────────────────────────────────────────────────────
    // 4. AUTO TICKET  –  AI agent ne issue decide kiya, ticket banao
    // ─────────────────────────────────────────────────────────────────
    public function createTicket(Request $request): JsonResponse
    {
        $request->validate([
            'session_id'  => 'required|string',
            'priority'    => 'required|in:low,medium,high,emergency',
            'category'    => 'required|in:maintenance,bus_route,water,electricity,sanitation,other',
            'description' => 'required|string',
        ]);

        $call = Call::where('session_id', $request->session_id)->firstOrFail();

        $ticket = Ticket::create([
            'call_id'           => $call->id,
            'triage_engine_id'  => 'triage_v2.1',
            'status'            => 'backlog',
            'priority'          => $request->priority,
            'category'          => $request->category,
            'description'       => $request->description,
            'assigned_agent_id' => null,
        ]);

        return response()->json([
            'message' => 'Ticket created',
            'ticket'  => $ticket,
        ], 201);
    }
}
