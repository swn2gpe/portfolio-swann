<?php
session_start();

// Initialiser le panier s'il n'existe pas
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// VÃ©rifier si des donnÃ©es ont Ã©tÃ© envoyÃ©es
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? uniqid();
    $nom = $_POST['nom'] ?? 'Voyage';
    $prix = $_POST['prix'] ?? 0;
    $img = $_POST['img'] ?? '';
    $type_voyage = $_POST['type_voyage'] ?? 'Aller-Retour'; 
    $ville_depart = $_POST['ville_depart'] ?? 'Paris (CDG)';
    $date_depart = $_POST['date_depart'] ?? 'Date Inconnue';
    $quantite = intval($_POST['quantite'] ?? 1);
    if($quantite < 1) $quantite = 1;

    // Generate a unique ID for cart item based onID AND Type AND Details
    // This allows having "Paris - Cruise" and "Paris - Round Trip" as separate items
    // Also separate if dates are different? For simplicity, we stick to ID+Type for grouping, OR we include date to separate different dates.
    // Let's create a unique ID based on ALL params so different dates = different lines
    $cartId = $id . '_' . md5($type_voyage . $ville_depart . $date_depart);

    // VÃ©rifier si le produit est dÃ©jÃ  dans le panier (meme ID et meme TYPE et meme Details)
    $trouve = false;
    foreach ($_SESSION['panier'] as &$item) {
        // Check if cartId matches (compat with old logic) 
        if (isset($item['cart_id']) && $item['cart_id'] == $cartId) {
            $item['quantite'] += $quantite;
            $trouve = true;
            break;
        }
    }

    // Si pas trouvÃ©, l'ajouter
    if (!$trouve) {
        $_SESSION['panier'][] = [
            'id' => $id,
            'cart_id' => $cartId,
            'nom' => $nom,
            'prix' => $prix,
            'img' => $img,
            'quantite' => $quantite,
            'type' => $type_voyage,
            'ville_depart' => $ville_depart,
            'date_depart' => $date_depart
        ];
    }
    
    // SAUVEGARDE DB SI CONNECTÃ‰
    if (isset($_SESSION['email'])) {
        require_once 'db_config.php';
        if (!$conn->connect_error) {
            // RÃ©cupÃ©rer ID user
            $email = $_SESSION['email'];
            $stmt_user = $conn->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = ?");
            $stmt_user->bind_param("s", $email);
            $stmt_user->execute();
            $res = $stmt_user->get_result();
            $stmt_user->close();
            if($res->num_rows > 0) {
                // Ensure table exists
                try {
                    $conn->query("CREATE TABLE IF NOT EXISTS panier_sauvegarde (
                        id_utilisateur INT PRIMARY KEY,
                        contenu_json LONGTEXT NOT NULL,
                        date_mise_a_jour TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
                } catch (Exception $e) {
                    // Table existe dÃ©jÃ  ou erreur FK ignorÃ©e
                }

                $uid = $res->fetch_assoc()['id_utilisateur'];
                $json = json_encode($_SESSION['panier']);
                
                // Insert or Update (MySQL specific syntax)
                $stmt = $conn->prepare("INSERT INTO panier_sauvegarde (id_utilisateur, contenu_json) VALUES (?, ?) ON DUPLICATE KEY UPDATE contenu_json = ?");
                $stmt->bind_param("iss", $uid, $json, $json);
                $stmt->execute();
                $stmt->close();
            }
            $conn->close();
        }
    }
}

// Rediriger vers la page prÃ©cÃ©dente (ou le panier)
header('Location: panier.php');
exit;
?>
