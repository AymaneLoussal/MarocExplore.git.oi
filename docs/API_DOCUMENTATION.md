# MarocExplore REST API Documentation

**Base URL**: `http://localhost:8000/api`  
**Version**: v1  
**Auth**: Bearer Token (Sanctum)

## 📋 Response Format
```json
{
  "success": true,
  "message": "Success message",
  "data": {...},
  "pagination": {...} // for lists
}
```

---

## 🔐 **Authentication**

### `POST /auth/register`
**Create new user**
```json
{
  "name": "John Doe",
  "email": "john@example.com", 
  "password": "password123",
  "password_confirmation": "password123"
}
```
**Response 201**:
```json
{
  "success": true,
  "data": {
    "token": "1|abc123...",
    "user": {"id": 1, "name": "John Doe", "email": "..."}
  }
}
```
**Errors**: 422 (validation)

### `POST /auth/login`
**Authenticate user**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```
**Response 200**: Same as register

### `POST /auth/logout`
**Headers**: `Authorization: Bearer {{token}}`
**Response 200**: `{"success": true, "message": "Logged out"}`

### `GET /auth/me`
**Headers**: `Authorization: Bearer {{token}}`
**Response 200**: User profile

---

## 🗺️ **Itineraries**

### `GET /itineraries`
**List all itineraries (Public)**
**Query Params**:
- `category` - Filter by category (LIKE)
- `duration` - Exact or range (`3` or `2-7`)
- `keyword` - Search title
- `per_page` - Pagination (default 15)

**Response 200**:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Morocco Adventure",
      "category": "mountain",
      "duration": 7,
      "user": {"name": "John"},
      "destinations": [{"name": "Marrakech"}]
    }
  ],
  "pagination": {...}
}
```

### `POST /itineraries`
**Headers**: `Authorization: Bearer {{token}}`
**Body**:
```json
{
  "title": "My Trip",           // required
  "category": "beach",          // required  
  "duration": 5,                // required (integer)
  "image": "https://..."        // optional
}
```
**Response 201**: Created itinerary

### `GET /itineraries/{id}`
**Single itinerary (Public)**
**Response 200**: Full itinerary + creator + destinations

### `PUT /itineraries/{id}`
**Headers**: `Authorization: Bearer {{token}}` (owner only)
**Response 200**: Updated itinerary  
**Error 403**: Unauthorized

### `DELETE /itineraries/{id}` 
**Headers**: `Authorization: Bearer {{token}}` (owner only)

---

## 🏛️ **Destinations** (Nested)

### `GET /itineraries/{itinerary_id}/destinations`
**Public list of itinerary destinations**

### `POST /itineraries/{itinerary_id}/destinations`
**Headers**: `Authorization: Bearer {{token}}` (owner only)
**Body**:
```json
{
  "name": "Marrakech",                    // required
  "lodging": "Riad Dar Bounouar",
  "places_to_visit": "Jemaa el-Fna...",
  "activities": "Shopping, camel ride",
  "foods_to_try": "Tagine, couscous"
}
```
**Response 201**  
**Error 422**: Less than 2 destinations

### `GET /itineraries/{itinerary_id}/destinations/{id}`
**Single destination**

### `PUT` / `DELETE` same URL
**Owner only**

---

## ⭐ **Favorites** 

### `POST /favorites/{itinerary_id}`
**Headers**: `Authorization: Bearer {{token}}`
**Response 201**  
**Error 409**: Already favorited

### `DELETE /favorites/{itinerary_id}`
**Headers**: `Authorization: Bearer {{token}}`
**Response 200**

### `GET /favorites`
**Headers**: `Authorization: Bearer {{token}}`
**User's favorited itineraries (paginated)**

---

## 🔍 **Error Responses**
```
401 Unauthorized          - No/missing token
403 Forbidden             - Owner-only access  
409 Conflict              - Duplicate favorite
422 Unprocessable Entity  - Validation failed
404 Not Found             - Resource missing
500 Server Error          - Unexpected
```

## 🧪 **Postman Collection**
Import `MarocExplore.postman_collection.json`

**Production-ready API documentation complete!** 📚

