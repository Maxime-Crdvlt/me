<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// CONNECTING TO THE DATABASE
require_once '../db_connection.php';

// TREATMENT
try {
    $sql = "SELECT `id`, `title`, `start`, `end`, `place`, `description` FROM experiences ORDER BY `start` ASC";
    $stmt = $connexionDB->prepare($sql);
    $stmt->execute();
    $experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($experiences);
} catch (PDOException $e) {
    error_log("[EXPERIENCES] Selection failed: " . $e->getMessage());
    echo json_encode(['status' => "error", 'message' => "Echec lors de la recherche des données"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;