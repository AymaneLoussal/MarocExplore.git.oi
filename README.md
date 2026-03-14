# MarocExplore REST API

## 📋 Project Overview
Complete Laravel REST API for Morocco travel itineraries with authentication, CRUD operations, favorites, and advanced search/filtering.

## 🚀 Features

### Authentication (Laravel Sanctum)
```
POST  /api/auth/register    # Create user
POST  /api/auth/login       # Get token
GET   /api/auth/me          # Profile  
POST  /api/auth/logout      # Logout
```

### Itineraries (Main Resource)
```
GET   /api/itineraries                    # List all (paginated)
GET   /api/itineraries/{id}               # Single itinerary
POST  /api/itineraries                    # Create (auth)
PUT   /api/itineraries/{id}               # Update (owner)
DELETE /api/itineraries/{id}              # Delete (owner)
```

**Search & Filter:**
```
?category=plage&duration=3-7&keyword=atlas&per_page=20
```

### Destinations (Nested)
```
GET    /api/itineraries/{id}/destinations    # List
POST   /api/itineraries/{id}/destinations    # Create
GET    /api/itineraries/{id}/destinations/{dest}
PUT    /api/itineraries/{id}/destinations/{dest}
DELETE /api/itineraries/{id}/destinations/{dest}
```
**Rule:** Minimum 2 destinations per itinerary

### Favorites
```
POST   /api/favorites/{itinerary}      # Add ⭐
DELETE /api/favorites/{itinerary}      # Remove
GET    /api/favorites                 # User's favorites
```

### Supporting Resources
```
Places / Categories / Regions - Full CRUD APIs
```

## 🛠 Setup

```bash
cd MarocExplore
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## 🗄 Database Schema
```
users → itineraries → destinations
         ↕
       favorites (pivot)
```

## 📊 API Response Format
```json
{
  "success": true,
  "message": "...",
  "data": {...},
  "pagination": {...}
}
```

## 🎯 Business Rules
- Owner-only CRUD for itineraries/destinations
- Minimum 2 destinations per itinerary
- Duplicate favorites prevention
- Cascade deletes

**Production-ready Laravel 12 API!** 🚀

