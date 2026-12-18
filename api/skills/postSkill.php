<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../check-admin.php';

// CONNECTING TO THE DATABASE
require_once __DIR__ . '/../db_connection.php';

// RETRIEVING DATA FROM THE FORM
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $type = $_POST['type'] ?? '';
} else {
    echo json_encode(['status' => "error", 'message' => "Aucun formulaire reçu"]);
    exit;
}

// TREATMENT
if (!empty($name) && !empty($category) && !empty($type)) {
    try {
        $sql = "INSERT INTO skills (name, category, type) VALUES (:name, :category, :type)";
        $stmt = $connexionDB->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':category' => $category,
            ':type' => $type
        ]);
        echo json_encode(['status' => "success", 'message' => "Compétence ajoutée avec succès"]);
    } catch (PDOException $e) {
        error_log("[SKILLS] Insertion failed: " . $e->getMessage());
        echo json_encode(['status' => "error", 'message' => "Echec lors de l'ajout de la compétence"]);
    }
} else {
    echo json_encode(['status' => "error", 'message' => "Tous les champs sont obligatoires"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;