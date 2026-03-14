<?php
// Create SQLite database file
$dbPath = __DIR__ . '/MarocExplore/database/database.sqlite';
if (!file_exists($dbPath)) {
    touch($dbPath);
    echo "SQLite database created at: $dbPath";
} else {
    echo "Database already exists";
}

