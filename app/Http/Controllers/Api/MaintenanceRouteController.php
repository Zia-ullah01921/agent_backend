<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRoute;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MaintenanceRouteController extends Controller
{
    public function index(): JsonResponse
    {
        $routes = MaintenanceRoute::orderBy('scheduled_date', 'asc')->get();
        return response()->json($routes);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'area_name'      => 'required|string|max:200',
            'status'         => 'in:active,pending,completed',
            'scheduled_date' => 'required|date',
        ]);

        $route = MaintenanceRoute::create($validated);
        return response()->json($route, 201);
    }

    public function update(Request $request, MaintenanceRoute $maintenanceRoute): JsonResponse
    {
        $validated = $request->validate([
            'area_name'      => 'sometimes|string|max:200',
            'status'         => 'sometimes|in:active,pending,completed',
            'scheduled_date' => 'sometimes|date',
        ]);

        $maintenanceRoute->update($validated);
        return response()->json($maintenanceRoute);
    }

    public function destroy(MaintenanceRoute $maintenanceRoute): JsonResponse
    {
        $maintenanceRoute->delete();
        return response()->json(['message' => 'Route deleted successfully']);
    }
}
