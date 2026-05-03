<?php
session_start();
$total = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - EARTH TRAVEL</title>
    <!-- Style Flygo -->
    <link rel="stylesheet" href="css/style_flygo.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        /* Specific Glass Table Styles */
        .glass-table {
            width: 100%;
            border-collapse: collapse;
            color: white;
            margin-bottom: 30px;
        }
        .glass-table th {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .glass-table td {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            vertical-align: top;
        }
        .btn-checkout {
            background: #27ae60;
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            display: inline-block;
            transition: transform 0.3s;
        }
        .btn-checkout:hover {
            transform: scale(1.05);
            background: #2ecc71;
        }
        .btn-remove {
            color: #e74c3c; 
            background: rgba(255,255,255,0.1);
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-remove:hover {
            background: #e74c3c;
            color: white;
        }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            .glass-table thead {
                display: none;
            }
            .glass-table tbody tr {
                display: flex;
                flex-direction: column;
                padding: 16px;
                margin-bottom: 12px;
                background: rgba(255,255,255,0.05);
                border: 1px solid rgba(255,255,255,0.1);
                border-radius: 14px;
                gap: 10px;
            }
            .glass-table tbody td {
                display: block;
                padding: 6px 0;
                border: none;
            }
            .glass-table tbody td[style*="display:flex"] {
                flex-direction: column !important;
                align-items: flex-start !important;
            }
            .glass-table tbody td[style*="display:flex"] > div[style*="min-width:120px"] {
                min-width: 100% !important;
                width: 100% !important;
                height: 180px !important;
                border-radius: 12px;
            }
            .glass-table tbody td div[style*="grid-template-columns: repeat(2"] {
                grid-template-columns: 1fr !important;
            }
            .glass-card-item[style*="max-width: 1000px"] {
                margin: 0 12px !important;
                padding: 20px 16px !important;
            }
            div[style*="display:flex"][style*="justify-content:space-between"][style*="border-top"] {
                flex-direction: column !important;
                gap: 16px !important;
                align-items: stretch !important;
                text-align: center;
            }
            div[style*="display:flex"][style*="gap:10px"] {
                flex-direction: column !important;
            }
            .btn-checkout {
                text-align: center;
                padding: 15px 20px;
            }
        }

        @media (max-width: 480px) {
            .glass-card-item[style*="max-width: 1000px"] {
                margin: 0 8px !important;
                padding: 16px 12px !important;
            }
        }
    </style>
</head>
<body>

    <!-- Background -->
    <div class="bg-image" style="background-image: url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=3821&auto=format&fit=crop');"></div>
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
                <!-- Inbox -->
                <div class="inbox-wrapper">
                    <button class="inbox-btn" id="inboxBtn" title="Boîte de réception">
                        <i class="fa-solid fa-bell"></i>
                        <span class="inbox-badge" id="inboxBadge">0</span>
                    </button>
                    <div class="inbox-dropdown" id="inboxDropdown">
                        <div class="inbox-header"><h4><i class="fa-solid fa-inbox" style="margin-right:8px;"></i>Notifications</h4><span id="inboxCountLabel"></span></div>
                        <div id="inboxList"></div>
                    </div>
                </div>
                <div class="user-greeting">
                    <?php if(isset($_SESSION['user'])): ?>
                            <i class="fa-solid fa-circle" style="color: #2ecc71; font-size: 10px; margin-right: 5px;"></i>
                            <a href="dashboard.php" style="color: white; text-decoration: none; font-weight: 700;">Hello, <?php echo htmlspecialchars($_SESSION['user']); ?> !</a>
                    <?php else: ?>
                        <i class="fa-solid fa-circle" style="color: #e74c3c; font-size: 10px; margin-right: 5px;"></i>
                        <a href="login.php" style="color:white; text-decoration:none;"><i class="fa-solid fa-user"></i> Sign In</a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <?php include 'includes/promo_inbox.php'; ?>

        <!-- Page Hero -->
        <div class="page-hero">
            <h1>Votre Panier</h1>
            <p>Préparez votre départ vers l'inconnu.</p>
        </div>

        <!-- Glass Cart Container -->
        <div class="glass-card-item" style="max-width: 1000px; margin: 0 auto; padding: 40px; height: auto; min-height: 400px; display: block;">
            
            <?php if (!empty($_SESSION['panier'])): ?>
                
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Destination</th>
                            <th>Prix Unitaire</th>
                            <th>Quantité</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($_SESSION['panier'] as $index => $item): ?>
                             <?php 
                                // Gestion tolérante des clés
                                $prix = isset($item['prix']) ? $item['prix'] : 0;
                                $qt = isset($item['quantite']) ? $item['quantite'] : 1;
                                $subtotal = $qt * $prix;
                                $total += $subtotal;
                            ?>
                            <tr>
                                <td style="display:flex; align-items:flex-start; gap:20px;">
                                    <?php if(isset($item['img']) && !empty($item['img'])): ?>
                                        <div style="background-image: url('<?php echo (strpos($item['img'], 'http') === 0) ? $item['img'] : "img/" . $item['img']; ?>'); min-width:120px; height:90px; background-size:cover; background-position:center; border-radius:12px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);"></div>
                                    <?php endif; ?>
                                    
                                    <div style="flex: 1;">
                                        <div style="font-weight:bold; font-size:1.2rem; margin-bottom: 8px;">
                                            <?php echo isset($item['nom']) ? htmlspecialchars($item['nom']) : 'Produit'; ?>
                                        </div>
                                        
                                        <?php if(isset($item['type'])): ?>
                                            <div style="display: inline-block; font-size:0.8rem; color: #fff; background: linear-gradient(135deg, #f1c40f, #e67e22); padding: 4px 12px; border-radius: 15px; margin-bottom: 8px; font-weight: 600;">
                                                <i class="fa-solid fa-ticket"></i> <?php echo htmlspecialchars($item['type']); ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-top: 10px; font-size: 0.85rem;">
                                            <?php if(isset($item['ville_depart'])): ?>
                                                <div style="color: #bdc3c7;">
                                                    <i class="fa-solid fa-plane-departure" style="color: #3498db; margin-right: 5px;"></i>
                                                    <strong>Départ:</strong> <?php echo htmlspecialchars($item['ville_depart']); ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if(isset($item['date_depart'])): ?>
                                                <div style="color: #bdc3c7;">
                                                    <i class="fa-regular fa-calendar" style="color: #2ecc71; margin-right: 5px;"></i>
                                                    <strong>Date départ:</strong> <?php echo htmlspecialchars($item['date_depart']); ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if(isset($item['date_retour'])): ?>
                                                <div style="color: #bdc3c7;">
                                                    <i class="fa-solid fa-plane-arrival" style="color: #e74c3c; margin-right: 5px;"></i>
                                                    <strong>Retour:</strong> <?php echo htmlspecialchars($item['date_retour']); ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if(isset($item['duree'])): ?>
                                                <div style="color: #bdc3c7;">
                                                    <i class="fa-solid fa-clock" style="color: #9b59b6; margin-right: 5px;"></i>
                                                    <strong>Durée:</strong> <?php echo htmlspecialchars($item['duree']); ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if(isset($item['compagnie'])): ?>
                                                <div style="color: #bdc3c7;">
                                                    <i class="fa-solid fa-building" style="color: #1abc9c; margin-right: 5px;"></i>
                                                    <strong>Compagnie:</strong> <?php echo htmlspecialchars($item['compagnie']); ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if(isset($item['escales'])): ?>
                                                <div style="color: #bdc3c7;">
                                                    <i class="fa-solid fa-route" style="color: #f39c12; margin-right: 5px;"></i>
                                                    <strong>Escales:</strong> <?php echo htmlspecialchars($item['escales']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td style="vertical-align: middle; font-size: 1.1rem; font-weight: 600;"><?php echo number_format($prix, 2); ?> €</td>
                                <td style="vertical-align: middle; text-align: center; font-size: 1.1rem; font-weight: 600;"><?php echo $qt; ?></td>
                                <td style="vertical-align: middle; font-size: 1.2rem; font-weight: 700; color: #f1c40f;"><?php echo number_format($subtotal, 2); ?> €</td>
                                <td style="vertical-align: middle;">
                                    <a href="vider_panier.php" class="btn-remove" title="Supprimer">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div style="display:flex; justify-content:space-between; align-items:center; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 20px;">
                    <div style="font-size: 1.5rem; font-weight: 700;">
                        Total: <span style="color:#f1c40f;"><?php echo number_format($total, 2); ?> €</span>
                    </div>
                    
                    <div style="display:flex; gap:10px;">
                        <a href="vider_panier.php" style="padding: 15px 30px; background: rgba(231, 76, 60, 0.2); color:white; border-radius:50px; text-decoration:none; font-weight:600; transition:0.3s;">
                            Vider le panier
                        </a>
                        <a href="paiement.php" class="btn-checkout">
                             Payer <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

            <?php else: ?>
                
                <div style="text-align: center; padding: 60px 0;">
                    <i class="fa-solid fa-basket-shopping" style="font-size: 5rem; color: rgba(255,255,255,0.2); margin-bottom: 20px;"></i>
                    <h3 style="font-size: 1.5rem; margin-bottom: 20px;">Votre panier est vide</h3>
                    <a href="vols.php" class="glass-btn-action" style="display:inline-block; padding: 15px 30px;">
                        Découvrir nos destinations
                    </a>
                </div>

            <?php endif; ?>

        </div>
    </div>
    <script>
        // Profile Modal Logic
        const profileModal = document.getElementById('profileModal');
        const openProfileBtn = document.getElementById('openProfile');
        const closeProfileBtn = document.getElementById('closeProfile');

        if(openProfileBtn) {
            openProfileBtn.addEventListener('click', () => {
                if(profileModal) profileModal.classList.add('active');
            });
        }
        
        if(closeProfileBtn) {
            closeProfileBtn.addEventListener('click', () => {
                profileModal.classList.remove('active');
                const changeNameForm = document.getElementById('changeNameForm');
                const changePassForm = document.getElementById('changePassForm');
                const profileMainActions = document.getElementById('profileMainActions');
                if(changeNameForm) changeNameForm.style.display = 'none';
                if(changePassForm) changePassForm.style.display = 'none';
                if(profileMainActions) profileMainActions.style.display = 'block';
            });
        }

        function showChangeName() {
            document.getElementById('profileMainActions').style.display = 'none';
            document.getElementById('changeNameForm').style.display = 'block';
            document.getElementById('changePassForm').style.display = 'none';
        }
        function showChangePass() {
            document.getElementById('profileMainActions').style.display = 'none';
            document.getElementById('changeNameForm').style.display = 'none';
            document.getElementById('changePassForm').style.display = 'block';
        }
        function backToMain() {
            document.getElementById('profileMainActions').style.display = 'block';
            document.getElementById('changeNameForm').style.display = 'none';
            document.getElementById('changePassForm').style.display = 'none';
        }

        function updateProfile(action) {
            let formData = new FormData();
            formData.append('action', action);

            if (action === 'logout') {
                window.location.href = 'logout.php';
                return;
            }

            if (action === 'update_profile') {
                const name = document.getElementById('newNameInput').value;
                if(!name) return alert('Nom vide');
                formData.append('new_name', name);
            } else if (action === 'change_password') {
                const current = document.getElementById('currentPassInput').value;
                const newp = document.getElementById('newPassInput').value;
                if(!current || !newp) return alert('Champs vides');
                formData.append('current_password', current);
                formData.append('new_password', newp);
            }

            fetch('profile_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                if(data.success) {
                    window.location.reload(); 
                }
            });
        }
    </script>
    <?php if(isset($_SESSION['user'])): ?>
    <div class="modal-overlay" id="profileModal">
        <div class="profile-card">
            <button class="close-modal" id="closeProfile"><i class="fa-solid fa-xmark"></i></button>
            <div class="profile-header">
                <i class="fa-solid fa-circle-user"></i>
                <h3><?php echo htmlspecialchars($_SESSION['user']); ?></h3>
                <p style="font-size: 0.9rem; color:#777;"><?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?></p>
            </div>
            <div id="profileMainActions">
                <button class="btn-profile-action" onclick="showChangeName()">
                    <i class="fa-solid fa-pen"></i> Modifier mon nom
                </button>
                <button class="btn-profile-action" onclick="showChangePass()">
                    <i class="fa-solid fa-lock"></i> Changer le mot de passe
                </button>
                <div class="section-divider"></div>
                <button class="btn-profile-action btn-logout" onclick="updateProfile('logout')">
                    <i class="fa-solid fa-right-from-bracket"></i> Se déconnecter
                </button>
            </div>
            <div id="changeNameForm" style="display:none;">
                <h4 style="margin-bottom:15px;">Modifier le nom</h4>
                <div class="profile-form-group">
                    <label>Nouveau nom</label>
                    <input type="text" id="newNameInput" class="profile-input" placeholder="Votre nouveau nom" value="<?php echo htmlspecialchars($_SESSION['user']); ?>">
                </div>
                <div style="display:flex; gap:10px;">
                    <button class="btn-profile-action" style="background:#ddd; color:#333;" onclick="backToMain()">Annuler</button>
                    <button class="btn-profile-action" onclick="updateProfile('update_profile')">Enregistrer</button>
                </div>
            </div>
            <div id="changePassForm" style="display:none;">
                <h4 style="margin-bottom:15px;">Changer le mot de passe</h4>
                <div class="profile-form-group">
                    <label>Mot de passe actuel</label>
                    <input type="password" id="currentPassInput" class="profile-input">
                </div>
                <div class="profile-form-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" id="newPassInput" class="profile-input">
                </div>
                <div style="display:flex; gap:10px;">
                    <button class="btn-profile-action" style="background:#ddd; color:#333;" onclick="backToMain()">Annuler</button>
                    <button class="btn-profile-action" onclick="updateProfile('change_password')">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php include 'chatbot_widget.php'; ?>
<script src="js/responsive-nav.js" defer></script>
</body>
</html>

