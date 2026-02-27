<?php

use App\Http\Controllers\Api\CallerController;
use App\Http\Controllers\Api\CallController;
use App\Http\Controllers\Api\TranscriptController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\MaintenanceRouteController;
use App\Http\Controllers\Api\OutboundFollowupController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\InboundCallController;
use App\Http\Controllers\Api\VapiToolController;
use Illuminate\Support\Facades\Route;

// Dashboard Stats
Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

// Callers
Route::apiResource('callers', CallerController::class);

// Calls
Route::get('/calls/active', [CallController::class, 'active']);
Route::apiResource('calls', CallController::class);

// Transcripts
Route::get('/transcripts/by-call/{callId}', [TranscriptController::class, 'byCall']);
Route::get('/transcripts', [TranscriptController::class, 'index']);
Route::post('/transcripts', [TranscriptController::class, 'store']);
Route::delete('/transcripts/{transcript}', [TranscriptController::class, 'destroy']);

// Tickets
Route::apiResource('tickets', TicketController::class);

// Maintenance Routes
Route::apiResource('maintenance-routes', MaintenanceRouteController::class);

// Outbound Followups
Route::apiResource('followups', OutboundFollowupController::class);

// ── Inbound Call Webhooks (Twilio / Vapi.ai call karta hai) ──────────
Route::prefix('webhook')->group(function () {
    Route::post('/call/start',  [InboundCallController::class, 'callStart']);
    Route::post('/call/end',    [InboundCallController::class, 'callEnd']);
    Route::post('/transcript',  [InboundCallController::class, 'transcript']);
    Route::post('/ticket',      [InboundCallController::class, 'createTicket']);
});

// ── Vapi Function Calling Tools ───────────────────────────────────────
// Vapi AI call ke dauran yahan POST karta hai jab use DB data chahiye
// Vapi Dashboard > Assistant > Tools > Server URL = /api/vapi/tools
Route::post('/vapi/tools', [VapiToolController::class, 'handle']);
