<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Ticket::with('call.caller');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $tickets = $query->orderBy('created_at', 'desc')->get();
        return response()->json($tickets);
    }

    public function show(Ticket $ticket): JsonResponse
    {
        return response()->json($ticket->load('call.caller'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'call_id'           => 'required|exists:calls,id',
            'triage_engine_id'  => 'nullable|string|max:100',
            'status'            => 'in:backlog,in_progress,resolved,escalated',
            'priority'          => 'required|in:low,medium,high,emergency',
            'category'          => 'required|in:maintenance,bus_route,water,electricity,sanitation,other',
            'description'       => 'required|string',
            'assigned_agent_id' => 'nullable|integer',
        ]);

        $ticket = Ticket::create($validated);
        return response()->json($ticket, 201);
    }

    public function update(Request $request, Ticket $ticket): JsonResponse
    {
        $validated = $request->validate([
            'status'            => 'sometimes|in:backlog,in_progress,resolved,escalated',
            'priority'          => 'sometimes|in:low,medium,high,emergency',
            'category'          => 'sometimes|in:maintenance,bus_route,water,electricity,sanitation,other',
            'description'       => 'sometimes|string',
            'assigned_agent_id' => 'nullable|integer',
        ]);

        $ticket->update($validated);
        return response()->json($ticket->load('call.caller'));
    }

    public function destroy(Ticket $ticket): JsonResponse
    {
        $ticket->delete();
        return response()->json(['message' => 'Ticket deleted successfully']);
    }
}
