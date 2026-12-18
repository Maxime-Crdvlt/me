<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// CONNECTING TO THE DATABASE
require_once '../db_connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $project = $_POST['project'] ?? '';
} else {
    echo json_encode(['status' => "error", 'message' => "Aucun formulaire reçu"]);
    exit;
}

// TREATMENT
if (!empty($project)) {
    try {
        $sql = "SELECT `id`, `project`, `skill` FROM mobilizations WHERE project = :project";
        $stmt = $connexionDB->prepare($sql);
        $stmt->execute([
            ':project' => $project
        ]);
        $mobilizations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($mobilizations);
    } catch (PDOException $e) {
        error_log("[MOBILIZATIONS] Selection failed: " . $e->getMessage());
        echo json_encode(['status' => "error", 'message' => "Echec lors de la recherche des données"]);
    }
} else {
    echo json_encode(['status' => "error", 'message' => "Tous les champs sont obligatoires"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;