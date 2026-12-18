<?php
header('Content-Type: application/json; charset=utf-8');

// CONNECTING TO THE DATABASE
require_once __DIR__ . '/../db_connection.php';

// TREATMENT
try {
    $sql = "SELECT `id`, `label` FROM types";
    $stmt = $connexionDB->prepare($sql);
    $stmt->execute();
    $types = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($types);
} catch (PDOException $e) {
    error_log("[TYPES] Selection failed: " . $e->getMessage());
    echo json_encode(['status' => "error", 'message' => "Echec lors de la recherche des données"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;