<?php
require_once __DIR__ . '/db.php';
function garage_list(): array {
    $db = database();
    if (!$db) return [];
    try {
        return $db->query('SELECT id,name,city,specialty,rating,working_hours FROM garages ORDER BY rating DESC,id')->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}
