<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Call;
use App\Models\Caller;
use App\Models\MaintenanceRoute;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Vapi Function Calling Tools
 *
 * Vapi AI in-call ye endpoints call karta hai jab use data chahiye:
 *   - checkBusRoute    → user ne bus route ke baare mein pucha
 *   - createTicket     → AI ne complaint classify kar li
 *   - saveCallerInfo   → user ne naam/location diya
 */
class VapiToolController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // Vapi ka main entry point — sab tool calls yahan aate hain
    // ─────────────────────────────────────────────────────────────────
    public function handle(Request $request): JsonResponse
    {
        $toolName = $request->input('message.toolCallList.0.function.name')
                 ?? $request->input('tool_name')
                 ?? $request->input('name');

        $args = $request->input('message.toolCallList.0.function.arguments')
             ?? $request->input('parameters')
             ?? $request->input('arguments')
             ?? [];

        if (is_string($args)) {
            $args = json_decode($args, true) ?? [];
        }

        return match ($toolName) {
            'checkBusRoute'  => $this->checkBusRoute($args),
            'createTicket'   => $this->createTicketTool($args, $request),
            'saveCallerInfo' => $this->saveCallerInfo($args, $request),
            default          => response()->json(['result' => 'Tool not found: ' . $toolName], 404),
        };
    }

    // ─────────────────────────────────────────────────────────────────
    // TOOL 1: checkBusRoute
    // Jab user puche "Bus 42 kab aayegi?" ya "Is ilaqe mein kaam chal raha hai?"
    // Vapi yahan POST karta hai, Laravel DB se jawab deta hai
    // ─────────────────────────────────────────────────────────────────
    private function checkBusRoute(array $args): JsonResponse
    {
        $area  = $args['area']  ?? null;  // user ka area
        $route = $args['route'] ?? null;  // bus route number

        // Area ke mutabiq maintenance routes dhundo
        $query = MaintenanceRoute::query();

        if ($area) {
            $query->where('area_name', 'like', '%' . $area . '%');
        }

        $routes = $query->get();

        if ($routes->isEmpty()) {
            // Koi specific route nahi mila — saari active routes batao
            $active = MaintenanceRoute::where('status', 'active')->get();

            if ($active->isEmpty()) {
                return response()->json([
                    'result' => 'Is waqt koi maintenance kaam jari nahi hai. Bus service normal chal rahi hai.',
                ]);
            }

            $routeList = $active->map(fn($r) => $r->area_name . ' (' . $r->scheduled_date . ')')->join(', ');
            return response()->json([
                'result' => "Mukhtalif ilaqon mein kaam jari hai: {$routeList}. In ilaqon mein bus service متاثر ho sakti hai.",
            ]);
        }

        // Specific area mila
        $found = $routes->first();
        $statusUrdu = match ($found->status) {
            'active'    => 'kaam jari hai',
            'pending'   => 'kaam jald shuru hoga',
            'completed' => 'kaam mukammal ho gaya hai',
            default     => 'status maloom nahi',
        };

        return response()->json([
            'result' => "{$found->area_name} mein {$statusUrdu}. Scheduled date: {$found->scheduled_date}. Is liye bus service متاثر ho sakti hai.",
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // TOOL 2: createTicket
    // Jab AI ne complaint classify kar li — ticket automatically bane
    // ─────────────────────────────────────────────────────────────────
    private function createTicketTool(array $args, Request $request): JsonResponse
    {
        $sessionId   = $args['session_id']  ?? $request->input('call.id') ?? null;
        $priority    = $args['priority']    ?? 'medium';
        $category    = $args['category']    ?? 'bus_route';
        $description = $args['description'] ?? 'Bus route complaint via AI agent';

        // Call dhundo ya banao
        $call = null;
        if ($sessionId) {
            $call = Call::where('session_id', $sessionId)->first();
        }

        if (!$call) {
            // Fallback: latest active call lo
            $call = Call::where('status', 'active')->latest()->first();
        }

        if (!$call) {
            return response()->json(['result' => 'Ticket darj ho gayi hai. Jald rabta hoga.']);
        }

        // Duplicate ticket na bane
        $existing = Ticket::where('call_id', $call->id)->first();
        if ($existing) {
            return response()->json(['result' => "Aap ki shikayat pehle se darj hai. Ticket number {$existing->id}."]);
        }

        $ticket = Ticket::create([
            'call_id'           => $call->id,
            'triage_engine_id'  => 'vapi_ai_v1',
            'status'            => 'backlog',
            'priority'          => $priority,
            'category'          => $category,
            'description'       => $description,
            'assigned_agent_id' => null,
        ]);

        return response()->json([
            'result' => "Aap ki shikayat kamiyabi se darj ho gayi hai. Ticket number {$ticket->id}. Jald hi koi agent rabta karega.",
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // TOOL 3: saveCallerInfo
    // Jab user naam/location deta hai — DB update karo
    // ─────────────────────────────────────────────────────────────────
    private function saveCallerInfo(array $args, Request $request): JsonResponse
    {
        $sessionId = $args['session_id'] ?? $request->input('call.id') ?? null;
        $name      = $args['name']       ?? null;
        $location  = $args['location']   ?? null;

        if (!$sessionId) {
            return response()->json(['result' => 'Shukriya, aap ki معلومات darj ho gayi.']);
        }

        $call = Call::where('session_id', $sessionId)->with('caller')->first();

        if ($call && $call->caller) {
            $updateData = [];
            if ($name && $call->caller->name === 'Unknown Caller') {
                $updateData['name'] = $name;
            }
            if ($location) {
                $updateData['last_location'] = $location;
            }
            if (!empty($updateData)) {
                $call->caller->update($updateData);
            }
        }

        return response()->json([
            'result' => "Shukriya {$name}. Aap ki معلومات save ho gayi hain.",
        ]);
    }
}
