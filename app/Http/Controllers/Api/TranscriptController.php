<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transcript;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TranscriptController extends Controller
{
    public function index(): JsonResponse
    {
        $transcripts = Transcript::with('call')->orderBy('created_at', 'asc')->get();
        return response()->json($transcripts);
    }

    public function byCall(int $callId): JsonResponse
    {
        $transcripts = Transcript::where('call_id', $callId)
            ->orderBy('created_at', 'asc')
            ->get();
        return response()->json($transcripts);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'call_id'         => 'required|exists:calls,id',
            'speaker_type'    => 'required|in:caller,agent,bot',
            'audio_url'       => 'nullable|string|max:300',
            'text_content'    => 'required|string',
            'sentiment_score' => 'nullable|numeric|min:-1|max:1',
        ]);

        $transcript = Transcript::create($validated);
        return response()->json($transcript, 201);
    }

    public function destroy(Transcript $transcript): JsonResponse
    {
        $transcript->delete();
        return response()->json(['message' => 'Transcript deleted successfully']);
    }
}
