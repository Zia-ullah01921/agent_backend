<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OutboundFollowup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OutboundFollowupController extends Controller
{
    public function index(): JsonResponse
    {
        $followups = OutboundFollowup::with('call.caller')->orderBy('created_at', 'desc')->get();
        return response()->json($followups);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'original_call_id' => 'required|exists:calls,id',
            'status'           => 'in:pending,called,failed,completed',
            'retry_count'      => 'nullable|integer|min:0',
        ]);

        $followup = OutboundFollowup::create($validated);
        return response()->json($followup->load('call.caller'), 201);
    }

    public function update(Request $request, OutboundFollowup $outboundFollowup): JsonResponse
    {
        $validated = $request->validate([
            'status'      => 'sometimes|in:pending,called,failed,completed',
            'retry_count' => 'sometimes|integer|min:0',
        ]);

        $outboundFollowup->update($validated);
        return response()->json($outboundFollowup->load('call.caller'));
    }

    public function destroy(OutboundFollowup $outboundFollowup): JsonResponse
    {
        $outboundFollowup->delete();
        return response()->json(['message' => 'Follow-up deleted successfully']);
    }
}
