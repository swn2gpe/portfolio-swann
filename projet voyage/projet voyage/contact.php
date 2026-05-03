<?php
// contact.php - Envoi de mail avec sauvegarde en BDD
session_start();
require_once 'db_config.php';

// Configuration
$to_email = "swannphibel9@gmail.com";
$subject = "[PROJET VOYAGE] Nouveau message de contact";

// VÃ©rifie si les champs du formulaire sont envoyÃ©s
if (isset($_POST['name'], $_POST['email'], $_POST['message'])) {
    
    // Nettoyage des donnÃ©es
    $nom = str_replace(["\r", "\n"], ' ', htmlspecialchars(trim($_POST['name'])));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message']));

    // Validation
    if (empty($nom) || empty($email) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Erreur : Veuillez remplir correctement tous les champs.";
        exit;
    }

    // Enregistrement en base de donnÃ©es
    $user_id = isset($_SESSION['id']) ? $_SESSION['id'] : null;
    
    try {
        $stmt = $conn->prepare("INSERT INTO contact_messages (nom, email, message, user_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $nom, $email, $message, $user_id);
        $stmt->execute();
        $stmt->close();
    } catch (Exception $e) {
        error_log("Erreur lors de l'enregistrement du message de contact : " . $e->getMessage());
    }

    // Construction du mail
    $email_body = "Vous avez reÃ§u un nouveau message via le formulaire de contact du Projet Voyage.\n\n";
    $email_body .= "Nom : $nom\n";
    $email_body .= "Email : $email\n\n";
    $email_body .= "Message :\n$message\n";

    $headers = "From: $nom <$email>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Envoi
    // Note : Sur WampServer (local), la fonction mail() ne marchera pas sans config SMTP.
    // Sur AlwaysData (en ligne), cela marchera directement.
    mail($to_email, $subject, $email_body, $headers);
    
    // Redirection vers la page de contact avec message de succÃ¨s
    header("Location: contact_view.php?success=1");
    exit();

} else {
    echo "Veuillez remplir tous les champs du formulaire.";
}

$conn->close();
?>
