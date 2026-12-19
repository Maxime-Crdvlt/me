<?php
header('Content-Type: application/json; charset=utf-8');

// CONNECTING TO THE DATABASE
require_once __DIR__ . '/../db_connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $project = $_POST['project'] ?? '';
} else {
    echo json_encode(['status' => "error", 'message' => "Aucun formulaire reçu"]);
    exit;
}

// TREATMENT
if (!empty($project)) {
    try {
        $sql = "
            SELECT
                m.id,
                m.project AS project_id,
                p.name AS project_name,
                m.skill AS skill_id,
                s.name AS skill_name
            FROM mobilizations m
            INNER JOIN projects p ON m.project = p.id
            INNER JOIN skills s ON m.skill = s.id
            WHERE m.project = :project
            ORDER BY
                s.category ASC,
                s.type ASC,
                s.name ASC;
        ";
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