<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

require_once 'db_config.php';

$email = $_SESSION['email'];
$user_info = null;
$reservations = [];

/* Récupérer les infos de l'utilisateur */
$stmt = $conn->prepare("SELECT * FROM utilisateur WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $user_info = $result->fetch_assoc();
}
$stmt->close();

// 2. Récupérer les réservations (si l'utilisateur existe)
if ($user_info) {
    $user_id = $user_info['id_utilisateur'];
    
    // Jointure pour avoir les détails du voyage et de la destination
    $sql_res = "SELECT r.id_reservation, r.date_reservation, r.statut, v.date_depart, v.date_retour, v.prix, d.nom as dest_nom, d.pays, d.image 
                FROM reservation r
                JOIN voyage v ON r.id_voyage = v.id_voyage
                JOIN destination d ON v.id_destination = d.id_destination
                WHERE r.id_utilisateur = ?
                ORDER BY r.date_reservation DESC";
                
    $stmt = $conn->prepare($sql_res);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res_result = $stmt->get_result();
    $total_depenses = 0;
    while($row = $res_result->fetch_assoc()) {
        $reservations[] = $row;
        // Ajouter au total seulement si non annulé (optionnel, mais logique)
        // Si on veut le total absolu : 
        $total_depenses += $row['prix'];
    }
    $stmt->close();
}



// Fonction helper pour image (copié de voyage.php ou similaire pour fallback)
function getImage($nom) {
     // ... on peut réutiliser la logique d'image si besoin, mais ici on va laisser simple
     // Si l'image n'est pas dans la BDD (table destination n'a pas de colonne image dans le SQL dump ? Ah si, dans le dump je ne vois pas de colonne image dans Destination au début, mais je vois 'image' utilisé dans voyage.php. 
     // Attendons, dans voyage.php il y a un mapping manuel. Je vais le copier si besoin.
     
     // Pour simplifier le dash, on utilisera une image par défaut ou une URL directe si on a le temps de refaire le mapping.
     return 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=200&auto=format&fit=crop';
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace - Earth Travel</title>
    
    <!-- Flygo Style -->
    <link rel="stylesheet" href="css/style_flygo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
            padding: 40px 0;
            max-width: 1400px;
            margin: 0 auto;
        }

        @media (max-width: 900px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        .profile-sidebar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
            height: fit-content;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #0984e3, #6c5ce7);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .info-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: left;
        }

        .info-label {
            font-size: 0.85rem;
            color: var(--text-gray);
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .main-content {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .section-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .reservation-item {
            display: flex;
            gap: 20px;
            background: rgba(0,0,0,0.2);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            transition: transform 0.3s;
            align-items: center;
        }

        .reservation-item:hover {
            transform: translateX(10px);
            background: rgba(0,0,0,0.3);
        }

        .res-date {
            background: var(--accent-blue);
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            min-width: 80px;
        }

        .res-details {
            flex: 1;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-confirmée { background: rgba(46, 204, 113, 0.2); color: #2ecc71; }
        .status-en_attente { background: rgba(241, 196, 15, 0.2); color: #f1c40f; }
        .status-annulée { background: rgba(231, 76, 60, 0.2); color: #e74c3c; }

    </style>
</head>
<body>

    <!-- Background -->
    <div class="bg-image" style="background-image: url('https://images.unsplash.com/photo-1488085061387-422e29b40080?q=80&w=3731&auto=format&fit=crop');"></div>
    <div class="bg-overlay"></div>

    <div class="main-container scroll-layout">
        
        <!-- Navbar -->
        <header class="navbar">
            <div class="logo" style="display: flex; align-items: center; gap: 15px;">
                <a href="../../index.php?page=portfolio" title="Retour au Portfolio" style="color: white; text-decoration: none; display: flex; align-items: center; padding: 8px 15px; background: rgba(255,255,255,0.1); border-radius: 8px; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                    <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i>
                    <span style="font-size: 0.9rem;">Portfolio</span>
                </a>
                 <span style="font-weight: 800; font-size: 1.8rem; color: white; letter-spacing: 1px;">EARTH TRAVEL</span>
            </div>
            
            <nav class="nav-links">
                <a href="news.php">News</a>
                <a href="vols.php">Vols</a>
                <a href="croisieres.php">Croisières</a>
                <a href="contact_view.php">Contact</a>
            </nav>

            <div class="nav-actions">
                <div class="user-greeting">
                    <a href="index.php" style="color:white; margin-right:20px;">Accueil</a>
                    <a href="logout.php" class="glass-btn-action" style="padding: 8px 15px; background: rgba(231, 76, 60, 0.8); border:none;">Déconnexion</a>
                </div>
            </div>
        </header>

        <div class="dashboard-grid">
            
            <!-- Sidebar: User Profile -->
            <div class="profile-sidebar">
                <style>
                    .profile-avatar-container {
                        position: relative;
                        width: 120px;
                        height: 120px;
                        margin: 0 auto 20px;
                        border-radius: 50%;
                        overflow: hidden;
                        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
                        background: linear-gradient(135deg, #0984e3, #6c5ce7);
                    }
                    .profile-avatar-container img {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                    }
                    .profile-avatar-container .default-icon {
                        width: 100%;
                        height: 100%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 3rem;
                        color: white;
                    }
                    .profile-avatar-overlay {
                        position: absolute;
                        bottom: 0;
                        left: 0;
                        width: 100%;
                        height: 40px;
                        background: rgba(0, 0, 0, 0.6);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        opacity: 0;
                        transition: opacity 0.3s ease;
                        cursor: pointer;
                    }
                    .profile-avatar-container:hover .profile-avatar-overlay {
                        opacity: 1;
                    }
                    .profile-avatar-overlay i {
                        color: white;
                        font-size: 1.2rem;
                    }
                </style>
                <div class="profile-avatar-container">
                    <?php if (!empty($user_info['photo_profil']) && file_exists($user_info['photo_profil'])): ?>
                        <img src="<?php echo htmlspecialchars($user_info['photo_profil']); ?>" alt="Profil">
                    <?php else: ?>
                        <div class="default-icon"><i class="fa-solid fa-user"></i></div>
                    <?php endif; ?>
                    
                    <form id="avatarForm" action="upload_avatar.php" method="POST" enctype="multipart/form-data">
                        <label for="avatarInput" class="profile-avatar-overlay">
                            <i class="fa-solid fa-camera"></i>
                        </label>
                        <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display: none;" onchange="document.getElementById('avatarForm').submit();">
                    </form>
                </div>
                <h2 style="margin-bottom: 5px;"><?php echo htmlspecialchars($user_info['nom'] ?? 'Utilisateur'); ?></h2>
                <p style="color: var(--text-gray); margin-bottom: 30px;"><?php echo htmlspecialchars($email); ?></p>

                <div class="info-card">
                    <div class="info-label">Membre depuis</div>
                    <div style="font-weight:600;"><?php echo (isset($user_info['date_inscription']) && $user_info['date_inscription'] && $user_info['date_inscription'] != '0000-00-00') ? date('d/m/Y', strtotime($user_info['date_inscription'])) : 'Récemment'; ?></div>
                </div>

                <div class="info-card">
                    <div class="info-label">Statut</div>
                    <div style="color: #2ecc71; font-weight:600;"><i class="fa-solid fa-check-circle"></i> Vérifié</div>
                </div>
                
                <div class="info-card">
                    <div class="info-label">Total Dépenses</div>
                    <div style="color: #f1c40f; font-weight:600; font-size: 1.2rem;">
                        <?php echo number_format($total_depenses ?? 0, 2); ?> €
                    </div>
                </div>

                <hr style="border:0; height:1px; background:rgba(255,255,255,0.2); margin: 30px 0;">

                <div style="display:flex; flex-direction:column; gap:10px;">
                    <button class="glass-btn-action" style="width:100%; text-align:left; border:none; cursor:pointer;" onclick="showSection('settings')">
                        <i class="fa-solid fa-gear" style="margin-right:10px;"></i> Paramètres
                    </button>
                    <button class="glass-btn-action" style="width:100%; text-align:left; border:none; cursor:pointer;" onclick="showSection('reservations')">
                        <i class="fa-solid fa-list" style="margin-right:10px;"></i> Mes Réservations
                    </button>

                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                
                <div id="section-reservations">
                <!-- Welcome Section -->
                <div class="section-box">
                    <h1 style="font-size: 2rem; margin-bottom: 10px;">Tableau de Bord</h1>
                    <p style="color: var(--text-gray);">Gérez vos voyages, vos réservations et vos préférences.</p>
                </div>

                <!-- Last Order from Session (Immediate feedback) -->
                <?php if(isset($_SESSION['last_order'])): ?>
                <div class="section-box" style="background: linear-gradient(135deg, rgba(9, 132, 227, 0.2), rgba(108, 92, 231, 0.2)); border: 1px solid rgba(9, 132, 227, 0.4);">
                    <h3 style="margin-bottom: 15px;"><i class="fa-solid fa-receipt"></i> Dernière Commande (Session)</h3>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <div style="font-weight:bold;">Commande #<?php echo $_SESSION['last_order']['order_id']; ?></div>
                            <div style="font-size:0.9rem; opacity:0.8;">Date: <?php echo $_SESSION['last_order']['date']; ?></div>
                        </div>
                        <div style="font-size:1.5rem; font-weight:bold; color:#f1c40f;">
                            <?php echo number_format($_SESSION['last_order']['total'], 2); ?> €
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Reservations List from DB -->
                <div class="section-box">
                    <h3 style="margin-bottom: 20px; display:flex; align-items:center; gap:10px;">
                        <i class="fa-solid fa-plane-departure"></i> Mes Réservations
                    </h3>

                    <?php if (count($reservations) > 0): ?>
                        <?php foreach($reservations as $res): 
                            $date_res = date('d M', strtotime($res['date_reservation']));
                            $status_class = 'status-' . strtolower(str_replace(' ', '_', $res['statut']));
                            
                            $today = date('Y-m-d');
                            $isExpired = ($res['date_retour'] < $today);
                        ?>
                        <div class="reservation-item <?php echo $isExpired ? 'expired-ticket' : ''; ?>" style="position:relative; overflow:hidden;">
                            <?php if($isExpired): ?>
                                <div class="expired-badge">EXPIRÉ</div>
                            <?php endif; ?>
                            
                            <div class="res-date">
                                <div style="font-weight:bold; font-size:1.2rem;"><?php echo explode(' ', $date_res)[0]; ?></div>
                                <div style="font-size:0.8rem;"><?php echo explode(' ', $date_res)[1]; ?></div>
                            </div>
                            <div class="res-details">
                                <h4 style="font-size:1.1rem; margin-bottom:5px;"><?php echo htmlspecialchars($res['dest_nom']); ?> (<?php echo htmlspecialchars($res['pays']); ?>)</h4>
                                <div style="font-size:0.9rem; color: var(--text-gray);">
                                    Du <?php echo date('d/m/Y', strtotime($res['date_depart'])); ?> 
                                    au <?php echo date('d/m/Y', strtotime($res['date_retour'])); ?>
                                </div>

                                <?php 
                                    // Progress Bar Logic (based on journey dates)
                                    $departure_time = strtotime($res['date_depart']);
                                    $return_time = strtotime($res['date_retour']);
                                    $current_time = time();

                                    $pct = 0;
                                    $days_left = 0;
                                    $progressLabel = '';

                                    if ($current_time < $departure_time) {
                                        $pct = 0;
                                        $days_left = ceil(($departure_time - $current_time) / (60*60*24));
                                        $progressLabel = "J-" . max(0, $days_left);
                                    } elseif ($current_time >= $departure_time && $current_time < $return_time) {
                                        $duration = $return_time - $departure_time;
                                        $passed = $current_time - $departure_time;
                                        $pct = $duration > 0 ? ($passed / $duration) * 100 : 100;
                                        $pct = max(0, min(100, $pct));
                                        $days_left = ceil(($return_time - $current_time) / (60*60*24));
                                        $progressLabel = $days_left > 0 ? "J-" . $days_left : "Bon voyage !";
                                    } else {
                                        $pct = 100;
                                        $days_left = 0;
                                        $progressLabel = 'Terminé';
                                    }

                                    // Bar Color
                                    $barColor = '#3498db';
                                    if($current_time < $departure_time && $days_left <= 3 && $days_left > 0) {
                                        $barColor = '#e74c3c';
                                    } elseif ($current_time >= $departure_time && $current_time < $return_time) {
                                        $barColor = '#2ecc71';
                                    } elseif ($current_time >= $return_time) {
                                        $barColor = '#95a5a6';
                                    }
                                ?>
                                <?php if(!$isExpired && $res['statut'] !== 'Annulée'): ?>
                                    <div style="margin-top:10px; width:100%; max-width:250px;">
                                        <div style="display:flex; justify-content:space-between; font-size:0.7rem; color:#7f8c8d; margin-bottom:3px;">
                                            <span>Progression</span>
                                            <span><?php echo $progressLabel; ?></span>
                                        </div>
                                        <div style="width:100%; height:8px; background:#e0e0e0; border-radius:4px; overflow:hidden;">
                                            <div style="height:100%; width:<?php echo $pct; ?>%; background:<?php echo $barColor; ?>; border-radius:4px; transition: width 1s;"></div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div style="text-align:right; display:flex; flex-direction:column; align-items:flex-end;">
                                <div class="status-badge <?php echo $status_class; ?>" style="<?php echo ($res['statut'] === 'Annulée') ? 'background:#e74c3c; color:white;' : 'display:inline-block; margin-bottom:5px;'; ?>">
                                    <?php echo ucfirst($res['statut']); ?>
                                </div>
                                <div style="font-weight:bold; margin-bottom:5px;"><?php echo $res['prix']; ?> €</div>
                                
                                <?php if($res['statut'] !== 'Annulée'): ?>
                                    <div style="display:flex; gap:5px;">
                                        <a href="ticket.php?id=<?php echo $res['id_reservation']; ?>" target="_blank" class="glass-btn-action" style="font-size:0.8rem; padding:5px 10px; text-decoration:none; display:inline-flex; align-items:center; gap:5px;">
                                            <i class="fa-solid fa-ticket"></i> Billet
                                        </a>
                                        <?php if(!$isExpired): ?>
                                        <button onclick="cancelReservation(<?php echo $res['id_reservation']; ?>)" class="glass-btn-action" style="font-size:0.8rem; padding:5px 10px; background:rgba(231, 76, 60, 0.1); color:#e74c3c; border:1px solid rgba(231, 76, 60, 0.3); cursor:pointer;">
                                            <i class="fa-solid fa-ban"></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px; color: var(--text-gray);">
                            <i class="fa-solid fa-suitcase-rolling" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
                            <p>Vous n'avez pas encore de réservation enregistrée.</p>
                            <a href="vols.php" class="glass-btn-action" style="display:inline-block; margin-top:15px; text-decoration:none;">Explorer les vols</a>
                        </div>
                    <?php endif; ?>
                </div>
                </div> <!-- End section-reservations -->

                <!-- SETTINGS SECTION (Initially Hidden) -->
                <div id="section-settings" style="display:none;">
                    <div class="section-box">
                        <h1 style="font-size: 2rem; margin-bottom: 10px;">Paramètres du compte</h1>
                        <p style="color: var(--text-gray);">Modifiez vos informations de connexion.</p>
                    </div>

                    <div class="section-box">
                        <h3 style="margin-bottom:20px;">Changer d'adresse email</h3>
                        <form onsubmit="handleProfileUpdate(event, 'update_email')">
                             <div style="margin-bottom:15px;">
                                <label style="display:block; margin-bottom:5px;">Nouvelle adresse email</label>
                                <input type="email" name="new_email" required class="form-control" style="width:100%; padding:10px; border-radius:5px; border:1px solid #ccc;">
                            </div>
                            <div style="margin-bottom:15px;">
                                <label style="display:block; margin-bottom:5px;">Confirmer avec mot de passe actuel</label>
                                <input type="password" name="password_confirm" required class="form-control" style="width:100%; padding:10px; border-radius:5px; border:1px solid #ccc;">
                            </div>
                            <button type="submit" class="glass-btn-action" style="border:none; cursor:pointer;">Enregistrer</button>
                        </form>
                    </div>

                    <div class="section-box">
                        <h3 style="margin-bottom:20px;">Changer de mot de passe</h3>
                        <form onsubmit="handleProfileUpdate(event, 'change_password')">
                             <div style="margin-bottom:15px;">
                                <label style="display:block; margin-bottom:5px;">Mot de passe actuel</label>
                                <input type="password" name="current_password" required class="form-control" style="width:100%; padding:10px; border-radius:5px; border:1px solid #ccc;">
                            </div>
                            <div style="margin-bottom:15px;">
                                <label style="display:block; margin-bottom:5px;">Nouveau mot de passe</label>
                                <input type="password" name="new_password" required class="form-control" style="width:100%; padding:10px; border-radius:5px; border:1px solid #ccc;">
                            </div>
                            <button type="submit" class="glass-btn-action" style="border:none; cursor:pointer;">Mettre à jour</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>


    function showSection(sectionName) {
        document.getElementById('section-reservations').style.display = 'none';
        document.getElementById('section-settings').style.display = 'none';

        
        document.getElementById('section-' + sectionName).style.display = 'block';
    }

    function cancelReservation(id) {
        if(confirm("Êtes-vous sûr de vouloir annuler cette réservation ? Cette action est irréversible.")) {
            const formData = new FormData();
            formData.append('action', 'cancel_reservation');
            formData.append('id_reservation', id);

            fetch('profile_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                if(data.success) {
                    location.reload();
                }
            })
            .catch(err => alert('Erreur: ' + err));
        }
    }

    function handleProfileUpdate(e, action) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        formData.append('action', action);

        fetch('profile_actions.php', {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            alert(data.message);
            if(data.success) {
                form.reset();
                if(action === 'update_email') location.reload();
            }
        })
        .catch(err => alert('Erreur: ' + err));
    }
    </script>
    <?php include 'chatbot_widget.php'; ?>
<script src="js/responsive-nav.js" defer></script>
</body>
</html>

