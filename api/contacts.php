<?php
header('Content-Type: application/json; charset=utf-8');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/../vendor/autoload.php';

// Retrieving Form Data
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $contact_name = $_POST['contact_name'] ?? '';
    $contact_email = $_POST['contact_email'] ?? '';
    $contact_message = $_POST['contact_message'] ?? '';
    $contact_email = filter_var($contact_email, FILTER_SANITIZE_EMAIL);
} else {
    echo json_encode(['status' => "error", 'message' => "Aucun formulaire reçu"]);
    exit;
}

// Data processing
if (!empty($contact_name) && !empty($contact_email) && !empty($contact_message)) {
    
    if (filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
        // Data Cleaning and Securing
        $safe_name = htmlspecialchars($contact_name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safe_email = htmlspecialchars($contact_email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safe_message = nl2br(htmlspecialchars($contact_message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
        // Send an email
        require_once __DIR__ . '/config_mail.php'; //import $mail_user, $mail_password
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'ssl0.ovh.net';
            $mail->SMTPAuth = true;
            $mail->Username = $mail_user;
            $mail->Password = $mail_password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;
            $mail->CharSet = PHPMailer::CHARSET_UTF8;

            $mail->setFrom($mail_user, "Mon Portfolio");
            $mail->addAddress($mail_user);
            $mail->addReplyTo($contact_email, $contact_name);

            $mail->isHTML(true);
            $mail->Subject = 'Nouveau message de ' . $contact_name;
            $mail->Body    = "
                <p><strong>Nom :</strong> {$safe_name}</p>
                <p><strong>Email :</strong> {$safe_email}</p>
                <p><strong>Message :</strong><br>{$safe_message}</p>
            ";
            $mail->send();
            echo json_encode(['status' => "success", 'message' => "Merci ! Votre message a bien été reçu"]);
        } catch (Exception $e) {
            error_log("[CONTACTS] Mailer error: {$mail->ErrorInfo}");
            echo json_encode(['status' => "error", 'message' => "L'e-mail n'a pas pu être envoyé..."]);
        }
    } else {
        echo json_encode(['status' => "error", 'message' => "Adresse e-mail invalide"]);
    }
    
} else {
    echo json_encode(['status' => "error", 'message' => "Tous les champs sont obligatoires"]);
}
