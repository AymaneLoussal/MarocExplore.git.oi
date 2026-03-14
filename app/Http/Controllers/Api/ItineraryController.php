<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ItineraryController extends BaseApiController
{
    /**
     * Create a new itinerary (authenticated users only).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'duration' => 'required|integer|min:1|max:365',
            'image' => 'nullable|url|max:500',
        ]);

        $validated['user_id'] = Auth::id();
        $itinerary = Itinerary::create($validated);

        $itinerary->load('user');

        return $this->successResponse(
            $itinerary,
            'Itinerary created successfully',
            201
        );
    }

    /**
     * Display a listing of itineraries (public).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Itinerary::with(['user', 'destinations']);

        // Keyword search in title
        if ($keyword = $request->get('keyword')) {
            $query->where('title', 'like', '%' . $keyword . '%');
        }

        // Category filter
        if ($category = $request->get('category')) {
            $query->where('category', 'like', '%' . $category . '%');
        }

        // Duration filter (exact or range)
        if ($duration = $request->get('duration')) {
            if (str_contains($duration, '-')) {
                [$min, $max] = explode('-', $duration);
                $query->whereBetween('duration', [$min, $max]);
            } else {
                $query->where('duration', $duration);
            }
        }

        $perPage = $request->get('per_page', 15);
        $itineraries = $query->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return $this->paginatedResponse($itineraries, 'Itineraries retrieved successfully');
    }

    /**
     * Display the specified itinerary.
     */
    public function show(Itinerary $itinerary): JsonResponse
    {
        $itinerary->load(['user', 'destinations', 'favorites']);

        return $this->successResponse(
            $itinerary,
            'Itinerary retrieved successfully'
        );
    }

    /**
     * Update the specified itinerary (owner only).
     */
    public function update(Request $request, Itinerary $itinerary): JsonResponse
    {
        if ($itinerary->user_id !== Auth::id()) {
            return $this->errorResponse('Unauthorized', 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|string|max:100',
            'duration' => 'sometimes|required|integer|min:1|max:365',
            'image' => 'sometimes|nullable|url|max:500',
        ]);

        $itinerary->update($validated);

        return $this->successResponse(
            $itinerary->fresh()->load('user'),
            'Itinerary updated successfully'
        );
    }

    /**
     * Remove the specified itinerary (owner only).
     */
    public function destroy(Itinerary $itinerary): JsonResponse
    {
        if ($itinerary->user_id !== Auth::id()) {
            return $this->errorResponse('Unauthorized', 403);
        }

        $itinerary->delete();

        return $this->successResponse(null, 'Itinerary deleted successfully', 200);
    }
}

