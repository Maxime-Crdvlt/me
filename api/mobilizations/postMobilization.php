<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../check-admin.php';

// CONNECTING TO THE DATABASE
require_once __DIR__ . '/../db_connection.php';

// RETRIEVING DATA FROM THE FORM
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $project = $_POST['project'] ?? '';
    $skill = $_POST['skill'] ?? '';
} else {
    echo json_encode(['status' => "error", 'message' => "Aucun formulaire reçu"]);
    exit;
}

// TREATMENT
if (!empty($project) && !empty($skill)) {
    try {
        $sql = "INSERT INTO mobilizations (project, skill) VALUES (:project, :skill)";
        $stmt = $connexionDB->prepare($sql);
        $stmt->execute([
            ':project' => $project,
            ':skill' => $skill
        ]);
        echo json_encode(['status' => "success", 'message' => "Mobilisation ajoutée avec succès"]);
    } catch (PDOException $e) {
        error_log("[MOBILIZATIONS] Insertion failed: " . $e->getMessage());
        echo json_encode(['status' => "error", 'message' => "Echec lors de l'ajout de la mobilisation"]);
    }
} else {
    echo json_encode(['status' => "error", 'message' => "Tous les champs sont obligatoires"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;