<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// CONNECTING TO THE DATABASE
require_once '../db_connection.php';

// TREATMENT
try {
    $sql = "SELECT `id`, `degree`, `start`, `end`, `place`, `description` FROM formations ORDER BY `start` ASC";
    $stmt = $connexionDB->prepare($sql);
    $stmt->execute();
    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($formations);
} catch (PDOException $e) {
    error_log("[FORMATIONS] Selection failed: " . $e->getMessage());
    echo json_encode(['status' => "error", 'message' => "Echec lors de la recherche des données"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;