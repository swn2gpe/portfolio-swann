<?php
session_start();
require_once 'db_config.php';
header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'message' => ''];

if (!isset($_SESSION['email'])) {
    echo json_encode(['success' => false, 'message' => 'Non connectÃ©']);
    exit;
}
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Erreur connexion DB']);
    exit;
}

$action = $_POST['action'] ?? '';
$email = $_SESSION['email'];

if ($action === 'update_profile') {
    $newName = trim($_POST['new_name']);
    if (!empty($newName)) {
        $stmt = $conn->prepare("UPDATE utilisateur SET nom = ? WHERE email = ?");
        $stmt->bind_param("ss", $newName, $email);
        if ($stmt->execute()) {
            $_SESSION['nom'] = $newName;
            $_SESSION['user'] = $newName; // Sync user session var
            $response['success'] = true;
            $response['message'] = 'Proifil mis Ã  jour avec succÃ¨s.';
        } else {
            $response['message'] = 'Erreur lors de la mise Ã  jour.';
        }
        $stmt->close();
    } else {
        $response['message'] = 'Le nom ne peut pas Ãªtre vide.';
    }
} elseif ($action === 'change_password') {
    $currentPass = $_POST['current_password'];
    $newPass = $_POST['new_password'];

    // Verify current password first
    $stmt = $conn->prepare("SELECT mot_de_passe FROM utilisateur WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
    
    if ($user && password_verify($currentPass, $user['mot_de_passe'])) {
        $hashedNewPass = password_hash($newPass, PASSWORD_DEFAULT);
        $updateAuth = $conn->prepare("UPDATE utilisateur SET mot_de_passe = ? WHERE email = ?");
        $updateAuth->bind_param("ss", $hashedNewPass, $email);
        if ($updateAuth->execute()) {
            $response['success'] = true;
            $response['message'] = 'Mot de passe modifiÃ© avec succÃ¨s.';
        } else {
            $response['message'] = 'Erreur lors de la modification.';
        }
    } else {
        $response['message'] = 'Mot de passe actuel incorrect.';
    }
} elseif ($action === 'update_email') {
    $newEmail = trim($_POST['new_email']);
    $passwordConfirm = $_POST['password_confirm'];
    
    if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Format email invalide']);
        exit;
    }

    // Verify password first
    $stmt = $conn->prepare("SELECT mot_de_passe FROM utilisateur WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if ($user && password_verify($passwordConfirm, $user['mot_de_passe'])) {
        // Check if new email exists
        $check = $conn->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = ?");
        $check->bind_param("s", $newEmail);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $response['message'] = 'Cet email est dÃ©jÃ  utilisÃ©.';
        } else {
            $update = $conn->prepare("UPDATE utilisateur SET email = ? WHERE email = ?");
            $update->bind_param("ss", $newEmail, $email);
            if ($update->execute()) {
                $_SESSION['email'] = $newEmail; // Update session
                $response['success'] = true;
                $response['message'] = 'Email mis Ã  jour avec succÃ¨s.';
            } else {
                $response['message'] = 'Erreur lors de la mise Ã  jour.';
            }
        }
    } else {
        $response['message'] = 'Mot de passe incorrect.';
    }
} elseif ($action === 'logout') {
    session_destroy();
    $response['success'] = true;
    $response['message'] = 'DÃ©connexion rÃ©ussie.';
} elseif ($action === 'cancel_reservation') {
    $resId = intval($_POST['id_reservation']);
    
    // Check ownership
    $check = $conn->prepare("SELECT id_reservation FROM reservation WHERE id_reservation = ? AND id_utilisateur = (SELECT id_utilisateur FROM utilisateur WHERE email = ?)");
    $check->bind_param("is", $resId, $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $update = $conn->prepare("UPDATE reservation SET statut = 'AnnulÃ©e' WHERE id_reservation = ?");
        $update->bind_param("i", $resId);
        if ($update->execute()) {
            $response['success'] = true;
            $response['message'] = 'RÃ©servation annulÃ©e.';
        } else {
            $response['message'] = 'Erreur lors de l\'annulation.';
        }
    } else {
        $response['message'] = 'RÃ©servation introuvable ou vous n\'avez pas les droits.';
    }
}

$conn->close();
echo json_encode($response);
exit;
?>
