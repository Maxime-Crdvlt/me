<?php
header('Content-Type: application/json; charset=utf-8');

// CONNECTING TO THE DATABASE
require_once __DIR__ . '/../db_connection.php';

// TREATMENT
try {
    $sql = "SELECT `id`, `name`, `description`, `link` FROM projects";
    $stmt = $connexionDB->prepare($sql);
    $stmt->execute();
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($projects);
} catch (PDOException $e) {
    error_log("[PROJECTS] Selection failed: " . $e->getMessage());
    echo json_encode(['status' => "error", 'message' => "Echec lors de la recherche des données"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;