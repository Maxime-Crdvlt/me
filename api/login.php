<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// CONNECTING TO THE DATABASE
require_once __DIR__ . '/db_connection.php';

// RETRIEVING DATA FROM THE FORM
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
} else {
    echo json_encode(['status' => "error", 'message' => "Aucun formulaire reçu"]);
    exit;
}

// TREATMENT
if (!empty($username) && !empty($password)) {
    try {
        $sql = "SELECT id, username, password FROM admins WHERE username = :username";
        $stmt = $connexionDB->prepare($sql);
        $stmt->execute([
            ':username' => $username
        ]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            echo json_encode(['status' => "success", 'message' => "Connexion réussie"]);
        } else {
            echo json_encode(['status' => "error", 'message' => "Identifiants incorrects"]);
        }
    } catch (PDOException $e) {
        error_log("[LOGIN] Selection failed: " . $e->getMessage());
        echo json_encode(['status' => "error", 'message' => "Echec lors de la recherche des données"]);
    }
} else {
    echo json_encode(['status' => "error", 'message' => "Tous les champs sont obligatoires"]);
}

// DISCONNECTING FROM THE DATABASE
$connexionDB = null;
