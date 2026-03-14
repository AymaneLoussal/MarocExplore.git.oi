<?php
/**
 * MarocExplore Advanced Query Examples
 * Laravel Query Builder Queries
 */

return [
    
    // 1. Get itineraries with their destinations
    'itineraries_with_destinations' => function () {
        return DB::table('itineraries')
            ->join('users', 'itineraries.user_id', '=', 'users.id')
            ->leftJoin('destinations', 'itineraries.id', '=', 'destinations.itinerary_id')
            ->select(
                'itineraries.*',
                'users.name as creator_name',
                'destinations.name as destination_name',
                'destinations.lodging'
            )
            ->get()
            ->groupBy('id');
    },

    // 2. Filter itineraries by category and duration
    'filter_by_category_duration' => function ($category, $duration) {
        return DB::table('itineraries')
            ->where('category', 'like', "%{$category}%")
            ->where('duration', $duration)
            ->with(['user', 'destinations'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    },

    // 3. Search itineraries by keyword in title (Eloquent)
    'search_by_title' => function ($keyword) {
        return Itinerary::where('title', 'like', "%{$keyword}%")
            ->withCount('favorites')
            ->with(['user', 'destinations'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    },

    // 4. Get most popular itineraries (based on favorites)
    'most_popular_itineraries' => function ($limit = 10) {
        return DB::table('itineraries')
            ->leftJoin('favorites', 'itineraries.id', '=', 'favorites.itinerary_id')
            ->select('itineraries.*', DB::raw('COUNT(favorites.id) as favorites_count'))
            ->groupBy('itineraries.id')
            ->orderByDesc('favorites_count')
            ->limit($limit)
            ->get();
    },

    // 5. Count itineraries by category
    'count_by_category' => function () {
        return DB::table('itineraries')
            ->select('category', DB::raw('COUNT(*) as count'))
            ->groupBy('category')
            ->orderByDesc('count')
            ->get();
    },

    // 6. Count users registered per month
    'users_per_month' => function () {
        return DB::table('users')
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as user_count')
            )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();
    },

    // Bonus: Advanced - Itineraries with most destinations
    'itineraries_by_destination_count' => function () {
        return DB::table('itineraries')
            ->select('itineraries.*', DB::raw('COUNT(destinations.id) as destination_count'))
            ->leftJoin('destinations', 'itineraries.id', '=', 'destinations.itinerary_id')
            ->groupBy('itineraries.id')
            ->having('destination_count', '>', 1)
            ->orderByDesc('destination_count')
            ->get();
    }
];

