<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Caller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CallerController extends Controller
{
    public function index(): JsonResponse
    {
        $callers = Caller::orderBy('created_at', 'desc')->get();
        return response()->json($callers);
    }

    public function show(Caller $caller): JsonResponse
    {
        return response()->json($caller->load('calls'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone_number'        => 'required|string|max:20|unique:callers',
            'name'                => 'required|string|max:100',
            'preferred_language'  => 'nullable|string|max:50',
            'last_location'       => 'nullable|string|max:200',
        ]);

        $caller = Caller::create($validated);
        return response()->json($caller, 201);
    }

    public function update(Request $request, Caller $caller): JsonResponse
    {
        $validated = $request->validate([
            'phone_number'        => 'sometimes|string|max:20|unique:callers,phone_number,' . $caller->id,
            'name'                => 'sometimes|string|max:100',
            'preferred_language'  => 'nullable|string|max:50',
            'last_location'       => 'nullable|string|max:200',
        ]);

        $caller->update($validated);
        return response()->json($caller);
    }

    public function destroy(Caller $caller): JsonResponse
    {
        $caller->delete();
        return response()->json(['message' => 'Caller deleted successfully']);
    }
}
