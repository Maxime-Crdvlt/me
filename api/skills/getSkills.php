<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// CONNECTING TO THE DATABASE
require_once '../db_connection.php';

// TREATMENT
try {
    $sql = "
    SELECT 
        s.id AS skill_id,
        s.name AS skill,
        t.id AS type_id,
        t.label AS type,
        c.id AS category_id,
        c.title AS category,
        c.icon AS category_icon
    FROM skills s
    INNER JOIN categories c ON s.category = c.id
    INNER JOIN types t ON s.type = t.id
    ORDER BY 
        c.id ASC, 
        t.id ASC;
    ";
    $stmt = $connexionDB->prepare($sql);
    $stmt->execute();
    $skills = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($skills);
} catch (PDOException $e) {
    error_log("[SKILLS] Selection failed: " . $e->getMessage());
    echo json_encode(['status' => "error", 'message' => "Echec lors de la recherche des données"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;