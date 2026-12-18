<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../check-admin.php';

// CONNECTING TO THE DATABASE
require_once __DIR__ . '/../db_connection.php';

// RETRIEVING DATA FROM THE FORM
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'] ?? '';
} else {
    echo json_encode(['status' => "error", 'message' => "Aucun formulaire reçu"]);
    exit;
}

// TREATMENT
if (!empty($id)) {
    try {
        // DELETION OF THE DATABASE CREATION
        $sql = "DELETE FROM mobilizations WHERE id = :id";
        $stmt = $connexionDB->prepare($sql);
        $stmt->execute([
            ':id' => $id
        ]);

        echo json_encode(['status' => "success", 'message' => "Mobilisation supprimée avec succès"]);
    } catch (PDOException $e) {
        error_log("[MOBILIZATIONS] Deletion failed: " . $e->getMessage());
        echo json_encode(['status' => "error", 'message' => "Echec lors de la suppression"]);
    }
} else {
    echo json_encode(['status' => "error", 'message' => "Tous les champs sont obligatoires"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;