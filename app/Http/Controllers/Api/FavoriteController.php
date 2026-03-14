<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Itinerary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends BaseApiController
{
    /**
     * Add itinerary to user's favorites.
     */
    public function store(Itinerary $itinerary): JsonResponse
    {
        // Check if already favorited
        $exists = Favorite::where('user_id', Auth::id())
            ->where('itinerary_id', $itinerary->id)
            ->exists();

        if ($exists) {
            return $this->errorResponse('Itinerary already in favorites', 409);
        }

        $favorite = Favorite::create([
            'user_id' => Auth::id(),
            'itinerary_id' => $itinerary->id,
        ]);

        return $this->successResponse(
            $favorite->load(['itinerary.user']),
            'Itinerary added to favorites',
            201
        );
    }

    /**
     * Remove itinerary from user's favorites.
     */
    public function destroy(Itinerary $itinerary): JsonResponse
    {
        $deleted = Favorite::where('user_id', Auth::id())
            ->where('itinerary_id', $itinerary->id)
            ->delete();

        if (!$deleted) {
            return $this->errorResponse('Favorite not found', 404);
        }

        return $this->successResponse(
            null,
            'Itinerary removed from favorites'
        );
    }

    /**
     * Get user's favorite itineraries.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);

        $favorites = Auth::user()->favorites()
            ->with(['itinerary' => function ($query) {
                $query->with(['user', 'destinations']);
            }])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return $this->paginatedResponse(
            $favorites,
            'Favorites retrieved successfully'
        );
    }
}

