<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../check-admin.php';

// CONNECTING TO THE DATABASE
require_once __DIR__ . '/../db_connection.php';

// RETRIEVING DATA FROM THE FORM
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $link = $_POST['link'] ?? '';
} else {
    echo json_encode(['status' => "error", 'message' => "Aucun formulaire reçu"]);
    exit;
}

// TREATMENT
if (!empty($name) && !empty($description) && !empty($link)) {
    try {
        $sql = "INSERT INTO projects (name, description, link) VALUES (:name, :description, :link)";
        $stmt = $connexionDB->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':link' => $link
        ]);
        echo json_encode(['status' => "success", 'message' => "Projet ajouté avec succès"]);
    } catch (PDOException $e) {
        error_log("[PROJECTS] Insertion failed: " . $e->getMessage());
        echo json_encode(['status' => "error", 'message' => "Echec lors de l'ajout du projet"]);
    }
} else {
    echo json_encode(['status' => "error", 'message' => "Tous les champs sont obligatoires"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;