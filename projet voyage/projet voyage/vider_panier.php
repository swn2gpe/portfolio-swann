<?php
session_start();
require_once 'db_config.php';

// VIDER DB SI CONNECTÉ
if (isset($_SESSION['email'])) {
    if (!$conn->connect_error) {
        $email = $_SESSION['email'];
        // Get ID
        $stmt_user = $conn->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = ?");
        $stmt_user->bind_param("s", $email);
        $stmt_user->execute();
        $res = $stmt_user->get_result();
        $stmt_user->close();
        if($res && $res->num_rows > 0) {
            $uid = intval($res->fetch_assoc()['id_utilisateur']);
            $stmt_del = $conn->prepare("DELETE FROM panier_sauvegarde WHERE id_utilisateur = ?");
            $stmt_del->bind_param("i", $uid);
            $stmt_del->execute();
            $stmt_del->close();
        }
        $conn->close();
    }
}

unset($_SESSION['panier']);
header("Location: panier.php");
exit;
?>
