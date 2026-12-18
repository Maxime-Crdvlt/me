<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../check-admin.php';

// CONNECTING TO THE DATABASE
require_once __DIR__ . '/../db_connection.php';

// RETRIEVING DATA FROM THE FORM
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'] ?? '';
    $title = $_POST['title'] ?? '';
    $start = $_POST['start'] ?? '';
    $end = $_POST['end'] ?? '';
    $place = $_POST['place'] ?? '';
    $description = $_POST['description'] ?? '';
} else {
    echo json_encode(['status' => "error", 'message' => "Aucun formulaire reçu"]);
    exit;
}

// TREATMENT
if (!empty($id) && !empty($title) && !empty($start) && !empty($end) && !empty($place) && !empty($description)) {
    try {
        $sql = "UPDATE experiences SET title = :title, start = :start, end = :end, place = :place, description = :description WHERE id = :id";
        $stmt = $connexionDB->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':start' => $start,
            ':end' => $end,
            ':place' => $place,
            ':description' => $description,
            ':id' => $id
        ]);
        echo json_encode(['status' => "success", 'message' => "Expérience modifiée avec succès"]);
    } catch (PDOException $e) {
        error_log("[EXPERIENCES] Update failed: " . $e->getMessage());
        echo json_encode(['status' => "error", 'message' => "Echec lors de la modification"]);
    }
} else {
    echo json_encode(['status' => "error", 'message' => "Tous les champs sont obligatoires"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;