<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Region::query();

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Pagination
        $perPage = $request->input('per_page', 15);
        $regions = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $regions,
            'message' => 'Regions retrieved successfully'
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:regions,slug',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
        ]);

        $region = Region::create($validated);

        return response()->json([
            'success' => true,
            'data' => $region,
            'message' => 'Region created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Region $region): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $region->load('places'),
            'message' => 'Region retrieved successfully'
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Region $region): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|max:255|unique:regions,slug,' . $region->id,
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
        ]);

        $region->update($validated);

        return response()->json([
            'success' => true,
            'data' => $region,
            'message' => 'Region updated successfully'
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Region $region): JsonResponse
    {
        $region->delete();

        return response()->json([
            'success' => true,
            'data' => null,
            'message' => 'Region deleted successfully'
        ], 200);
    }

    /**
     * Display places for a specific region.
     */
    public function places(Region $region): JsonResponse
    {
        $places = $region->places()->with(['category'])->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $places,
            'message' => 'Places for region retrieved successfully'
        ], 200);
    }
}

