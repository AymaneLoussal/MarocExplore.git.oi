<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Place::with(['category', 'region']);

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by region
        if ($request->has('region_id')) {
            $query->where('region_id', $request->region_id);
        }

        // Filter featured places
        if ($request->has('featured') && $request->featured === 'true') {
            $query->where('is_featured', true);
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Pagination
        $perPage = $request->input('per_page', 15);
        $places = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $places,
            'message' => 'Places retrieved successfully'
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'address' => 'nullable|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'region_id' => 'required|exists:regions,id',
            'image_url' => 'nullable|url',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_featured' => 'nullable|boolean',
        ]);

        $place = Place::create($validated);

        return response()->json([
            'success' => true,
            'data' => $place->load(['category', 'region']),
            'message' => 'Place created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $place = Place::with(['category', 'region'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $place,
            'message' => 'Place retrieved successfully'
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $place = Place::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'address' => 'nullable|string|max:500',
            'category_id' => 'sometimes|exists:categories,id',
            'region_id' => 'sometimes|exists:regions,id',
            'image_url' => 'nullable|url',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_featured' => 'nullable|boolean',
        ]);

        $place->update($validated);

        return response()->json([
            'success' => true,
            'data' => $place->load(['category', 'region']),
            'message' => 'Place updated successfully'
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $place = Place::findOrFail($id);
        $place->delete();

        return response()->json([
            'success' => true,
            'data' => null,
            'message' => 'Place deleted successfully'
        ], 200);
    }
}

