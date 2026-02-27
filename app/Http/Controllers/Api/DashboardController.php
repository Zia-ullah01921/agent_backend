<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Call;
use App\Models\Ticket;
use App\Models\Transcript;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        $calls      = Call::all();
        $tickets    = Ticket::all();
        $transcripts = Transcript::all();

        $avgSentiment = $transcripts->count() > 0
            ? round($transcripts->avg('sentiment_score'), 2)
            : 0;

        $callsPerHour = Call::selectRaw("DATE_FORMAT(started_at, '%H:00') as hour, COUNT(*) as count")
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->map(fn($r) => ['hour' => $r->hour, 'count' => (int) $r->count]);

        $categoryBreakdown = Ticket::selectRaw('category, COUNT(*) as value')
            ->groupBy('category')
            ->get()
            ->map(fn($r) => ['name' => ucfirst(str_replace('_', ' ', $r->category)), 'value' => (int) $r->value]);

        $priorityBreakdown = Ticket::selectRaw('priority, COUNT(*) as value')
            ->groupBy('priority')
            ->get()
            ->map(fn($r) => ['name' => ucfirst($r->priority), 'value' => (int) $r->value]);

        return response()->json([
            'totalCalls'        => $calls->count(),
            'activeCalls'       => $calls->where('status', 'active')->count(),
            'resolvedToday'     => $tickets->where('status', 'resolved')->count(),
            'pendingTickets'    => $tickets->whereIn('status', ['backlog', 'in_progress'])->count(),
            'emergencyCount'    => $tickets->where('priority', 'emergency')->count(),
            'avgSentiment'      => $avgSentiment,
            'callsPerHour'      => $callsPerHour,
            'categoryBreakdown' => $categoryBreakdown,
            'priorityBreakdown' => $priorityBreakdown,
        ]);
    }
}
