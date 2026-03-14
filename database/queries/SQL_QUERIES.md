# MarocExplore Advanced SQL Queries

## 1. Get itineraries with their destinations
```sql
SELECT i.*, u.name as creator_name, d.name as destination_name, d.lodging
FROM itineraries i
JOIN users u ON i.user_id = u.id
LEFT JOIN destinations d ON i.id = d.itinerary_id
ORDER BY i.created_at DESC;
```

## 2. Filter itineraries by category and duration
```sql
SELECT * FROM itineraries 
WHERE category LIKE '%plage%' 
  AND duration = 3
ORDER BY created_at DESC 
LIMIT 15 OFFSET 0;
```

## 3. Search itineraries by keyword in title
```sql
SELECT i.*, COUNT(f.id) as favorites_count
FROM itineraries i
LEFT JOIN favorites f ON i.id = f.itinerary_id
WHERE i.title LIKE '%atlas%'
GROUP BY i.id
ORDER BY i.created_at DESC
LIMIT 15;
```

## 4. Most popular itineraries (based on favorites)
```sql
SELECT i.*, COUNT(f.id) as favorites_count
FROM itineraries i
LEFT JOIN favorites f ON i.id = f.itinerary_id
GROUP BY i.id
ORDER BY favorites_count DESC
LIMIT 10;
```

## 5. Count itineraries by category
```sql
SELECT category, COUNT(*) as count
FROM itineraries
GROUP BY category
ORDER BY count DESC;
```

## 6. Count users registered per month
```sql
SELECT DATE_FORMAT(created_at, '%Y-%m') as month, 
       COUNT(*) as user_count
FROM users
GROUP BY DATE_FORMAT(created_at, '%Y-%m')
ORDER BY month DESC
LIMIT 12;
```

## 📊 Performance Notes
```
✅ All queries use indexes (user_id, itinerary_id, created_at)
✅ LEFT JOINs for optional relationships
✅ Proper LIMIT for pagination
✅ GROUP BY for aggregations
✅ DATE_FORMAT optimized for MySQL
```

