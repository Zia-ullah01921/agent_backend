<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Call;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CallController extends Controller
{
    public function index(): JsonResponse
    {
        $calls = Call::with('caller')->orderBy('started_at', 'desc')->get();
        return response()->json($calls);
    }

    public function active(): JsonResponse
    {
        $calls = Call::with('caller')
            ->where('status', 'active')
            ->orderBy('started_at', 'asc')
            ->get();
        return response()->json($calls);
    }

    public function show(Call $call): JsonResponse
    {
        return response()->json($call->load(['caller', 'transcripts', 'ticket', 'followup']));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'caller_id'  => 'required|exists:callers,id',
            'session_id' => 'required|string|max:100|unique:calls',
            'status'     => 'in:active,completed,dropped,transferred',
            'call_type'  => 'required|string|max:50',
            'started_at' => 'nullable|date',
            'ended_at'   => 'nullable|date',
        ]);

        $call = Call::create($validated);
        return response()->json($call->load('caller'), 201);
    }

    public function update(Request $request, Call $call): JsonResponse
    {
        $validated = $request->validate([
            'status'   => 'sometimes|in:active,completed,dropped,transferred',
            'ended_at' => 'nullable|date',
        ]);

        $call->update($validated);
        return response()->json($call->load('caller'));
    }

    public function destroy(Call $call): JsonResponse
    {
        $call->delete();
        return response()->json(['message' => 'Call deleted successfully']);
    }
}
