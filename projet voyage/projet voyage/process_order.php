<?php
session_start();

// Si le panier n'est pas vide, on sauvegarde la commande pour la confirmation
if (!empty($_SESSION['panier'])) {
    
    // Expand items based on quantity (e.g., 2 tickets to Paris = 2 items in final order)
    $expandedItems = [];
    foreach ($_SESSION['panier'] as $item) {
        $qty = isset($item['quantite']) ? intval($item['quantite']) : 1;
        if($qty < 1) $qty = 1;
        
        // --- PROMO CODE LOGIC ---
        if (isset($_GET['promo']) && strtoupper($_GET['promo']) === 'BIENVENUE15') {
            if(isset($item['prix'])) {
                $item['prix'] = floatval($item['prix']) * 0.85; // -15%
            }
        }
        
        for ($i=0; $i<$qty; $i++) {
            $clone = $item;
            $clone['quantite'] = 1; // Ticket unitaire
            $expandedItems[] = $clone;
        }
    }

    $_SESSION['last_order'] = [
        'items' => $expandedItems,
        'date' => date('d/m/Y'),
        'order_id' => strtoupper(uniqid('TICKET-')),
        'total' => 0
    ];

    // Calcul du total
    foreach ($expandedItems as $item) {
        $price = isset($item['prix']) ? $item['prix'] : 0;
        $_SESSION['last_order']['total'] += $price; // Each item is unitary now
    }


    // --- ENREGISTREMENT EN BDD SI CONNECTÃ‰ ---
    if (isset($_SESSION['email'])) {
        require_once 'db_config.php';
        if (!$conn->connect_error) {
            // Ensure table exists (just in case)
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

            $email = $_SESSION['email'];
            $stmt_user = $conn->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = ?");
            $stmt_user->bind_param("s", $email);
            $stmt_user->execute();
            $res = $stmt_user->get_result();
            $stmt_user->close();
            
            if ($res && $res->num_rows > 0) {
                $uid = $res->fetch_assoc()['id_utilisateur'];
                
                // On itÃ¨re sur les articles Ã©clatÃ©s (expandedItems) stockÃ©s dans last_order pour crÃ©er 1 voyage/rÃ©sa par ticket
                foreach ($_SESSION['last_order']['items'] as $key => $item) {
                    $id_dest = intval($item['id']); 
 
                    $date_d = $item['date_depart']; // String format "06 FÃ©vrier 2026"
                    // Convert date for SQL (YYYY-MM-DD)
                    // Simple parsing logic assuming French format "dd Month YYYY"
                    $months = ['Janvier'=>'01', 'FÃ©vrier'=>'02', 'Mars'=>'03', 'Avril'=>'04', 'Mai'=>'05', 'Juin'=>'06', 'Juillet'=>'07', 'AoÃ»t'=>'08', 'Septembre'=>'09', 'Octobre'=>'10', 'Novembre'=>'11', 'DÃ©cembre'=>'12'];
                    $parts = explode(' ', $date_d);
                    $sql_date_depart = date('Y-m-d'); // Fallback
                    $sql_date_retour = date('Y-m-d', strtotime('+10 days')); // Mock return date

                    if(count($parts) >= 3 && isset($months[$parts[1]])) {
                        $d = $parts[0];
                        $m = $months[$parts[1]];
                        $y = $parts[2];
                        $sql_date_depart = "$y-$m-$d";
                        $sql_date_retour = date('Y-m-d', strtotime($sql_date_depart . ' +10 days'));
                    }

                    $prix = floatval($item['prix']);

                    // VÃ©rifier si la destination existe, sinon utiliser id_destination = NULL ou crÃ©er
                    $id_dest_to_use = NULL;
                    $check_dest = $conn->query("SELECT id_destination FROM destination WHERE id_destination = $id_dest");
                    
                    if ($check_dest && $check_dest->num_rows > 0) {
                        // La destination existe, on l'utilise
                        $id_dest_to_use = $id_dest;
                    } else {
                        // La destination n'existe pas, on en crÃ©e une nouvelle sans forcer l'ID
                        $nom_dest = isset($item['nom']) ? $conn->real_escape_string($item['nom']) : 'Destination';
                        $pays = 'France'; // Valeur par dÃ©faut
                        $description = '';
                        $image_url = isset($item['img']) ? $conn->real_escape_string($item['img']) : '';
                        
                        $insert_dest = $conn->query("INSERT INTO destination (nom, pays, description, image) 
                                     VALUES ('$nom_dest', '$pays', '$description', '$image_url')");
                        
                        if ($insert_dest) {
                            $id_dest_to_use = $conn->insert_id;
                        }
                    }

                    // 1. CrÃ©er une entrÃ©e Voyage pour cet utilisateur/date spÃ©cifique
                    // (On crÃ©e un voyage "custom" pour l'historique car les dates sont dynamiques)
                    if ($id_dest_to_use) {
                        $stmt_v = $conn->prepare("INSERT INTO voyage (id_destination, date_depart, date_retour, prix) VALUES (?, ?, ?, ?)");
                        $stmt_v->bind_param("issd", $id_dest_to_use, $sql_date_depart, $sql_date_retour, $prix);
                        $stmt_v->execute();
                        $id_voyage = $conn->insert_id;
                        $stmt_v->close();
                    } else {
                        // Si on ne peut pas crÃ©er la destination, on skip ce voyage
                        continue;
                    }

                    // 2. CrÃ©er la rÃ©servation
                    if ($id_voyage) {
                        $date_res = date('Y-m-d');
                        $statut = 'confirmÃ©e';
                        $stmt_r = $conn->prepare("INSERT INTO reservation (id_utilisateur, id_voyage, date_reservation, statut) VALUES (?, ?, ?, ?)");
                        $stmt_r->bind_param("iiss", $uid, $id_voyage, $date_res, $statut);
                        $stmt_r->execute();
                        $id_res = $conn->insert_id;
                        $stmt_r->close();

                        // Save Reservation ID to session 
                        if (isset($_SESSION['last_order']['items'][$key])) {
                            $_SESSION['last_order']['items'][$key]['reservation_id'] = $id_res;
                        }
                    }
                }
                
                // Vider le panier sauvegardÃ© en BDD aprÃ¨s commande
                $stmt_del = $conn->prepare("DELETE FROM panier_sauvegarde WHERE id_utilisateur = ?");
                $stmt_del->bind_param("i", $uid);
                $stmt_del->execute();
                $stmt_del->close();
            }
            $conn->close();
        }
    }
    // ----------------------------------------

    // Vider le panier session
    unset($_SESSION['panier']);
}

// Redirection vers la page de confirmation (Ticket)
header("Location: confirmation.php");
exit;
?>
