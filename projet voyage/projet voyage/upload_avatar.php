<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

require_once 'db_config.php';

// CORRECTION AUTOMATIQUE : VÃ©rifier si la colonne existe, sinon la crÃ©er
$checkCol = $conn->query("SHOW COLUMNS FROM utilisateur LIKE 'photo_profil'");
if ($checkCol->num_rows == 0) {
    $conn->query("ALTER TABLE utilisateur ADD COLUMN photo_profil VARCHAR(255) DEFAULT NULL");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $file = $_FILES['avatar'];
    
    // VÃ©rifications de base
    if ($file['error'] !== UPLOAD_ERR_OK) {
        die("Erreur lors de l'upload. Code: " . $file['error']);
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        die("Type de fichier non autorisÃ©. Seules les images sont acceptÃ©es.");
    }

    // CrÃ©er le dossier s'il n'existe pas
    $uploadDir = 'img/avatars/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // GÃ©nÃ©rer un nom unique
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('avatar_', true) . '.' . $extension;
    $targetPath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        // Mettre Ã  jour la base de donnÃ©es
        $email = $_SESSION['email'];
        $stmt = $conn->prepare("UPDATE utilisateur SET photo_profil = ? WHERE email = ?");
        $stmt->bind_param("ss", $targetPath, $email);
        
        if ($stmt->execute()) {
            header("Location: dashboard.php?msg=avatar_updated");
        } else {
            echo "Erreur base de donnÃ©es.";
        }
        $stmt->close();
    } else {
        echo "Erreur lors de l'enregistrement du fichier.";
    }
} else {
    header("Location: dashboard.php");
}

$conn->close();
?>
