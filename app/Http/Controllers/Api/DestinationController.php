<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Itinerary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DestinationController extends BaseApiController
{
    /**
     * Store a new destination for an itinerary (owner/itinerary auth).
     */
    public function store(Request $request, Itinerary $itinerary): JsonResponse
    {
        // Verify user owns the itinerary
        if ($itinerary->user_id !== Auth::id()) {
            return $this->errorResponse('Unauthorized to modify this itinerary', 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'lodging' => 'nullable|string|max:1000',
            'places_to_visit' => 'nullable|string|max:2000',
            'activities' => 'nullable|string|max:2000',
            'foods_to_try' => 'nullable|string|max:2000',
        ]);

        $validated['itinerary_id'] = $itinerary->id;
        $destination = Destination::create($validated);

        // Check minimum destinations requirement
        $destinationCount = $itinerary->destinations()->count();
        if ($destinationCount < 2) {
            return $this->errorResponse(
                "Itinerary must have at least 2 destinations. Current: {$destinationCount}", 
                422
            );
        }

        return $this->successResponse(
            $destination->load('itinerary'),
            'Destination created successfully',
            201
        );
    }

    /**
     * Display destinations for an itinerary (public read).
     */
    public function index(Itinerary $itinerary): JsonResponse
    {
        $destinations = $itinerary->destinations()
            ->orderBy('created_at', 'asc')
            ->get();

        return $this->successResponse(
            $destinations,
            'Destinations retrieved successfully'
        );
    }

    /**
     * Display the specified destination.
     */
    public function show(Destination $destination): JsonResponse
    {
        $destination->load('itinerary.user');

        return $this->successResponse(
            $destination,
            'Destination retrieved successfully'
        );
    }

    /**
     * Update the specified destination (owner/itinerary auth).
     */
    public function update(Request $request, Destination $destination): JsonResponse
    {
        $itinerary = $destination->itinerary;
        if ($itinerary->user_id !== Auth::id()) {
            return $this->errorResponse('Unauthorized to modify this destination', 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'lodging' => 'nullable|string|max:1000',
            'places_to_visit' => 'nullable|string|max:2000',
            'activities' => 'nullable|string|max:2000',
            'foods_to_try' => 'nullable|string|max:2000',
        ]);

        $destination->update($validated);

        // Re-check minimum destinations after update
        $destinationCount = $itinerary->destinations()->count();
        if ($destinationCount < 2) {
            return $this->errorResponse(
                "Itinerary must have at least 2 destinations. Current: {$destinationCount}", 
                422
            );
        }

        return $this->successResponse(
            $destination->fresh()->load('itinerary'),
            'Destination updated successfully'
        );
    }

    /**
     * Remove the specified destination (owner/itinerary auth).
     */
    public function destroy(Destination $destination): JsonResponse
    {
        $itinerary = $destination->itinerary;
        if ($itinerary->user_id !== Auth::id()) {
            return $this->errorResponse('Unauthorized to delete this destination', 403);
        }

        // Check if deleting would violate minimum requirement
        $destinationCount = $itinerary->destinations()->count();
        if ($destinationCount <= 2) {
            return $this->errorResponse(
                "Cannot delete. Itinerary must have at least 2 destinations. Current: {$destinationCount}", 
                422
            );
        }

        $destination->delete();

        return $this->successResponse(
            null,
            'Destination deleted successfully'
        );
    }
}

