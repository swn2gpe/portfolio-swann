<?php 
session_start(); 
require_once 'db_config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Earth - Contact</title>
    
    <!-- Flygo Style -->
    <link rel="stylesheet" href="css/style_flygo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Leaflet Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
</head>
<body>

    <!-- Background -->
    <div class="bg-image" style="background-image: url('https://images.unsplash.com/photo-1501594907352-04cda38ebc29?q=80&w=3840&auto=format&fit=crop');"></div>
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
                <a href="contact_view.php" class="active">Contact</a>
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
                        <a href="login.php"><i class="fa-solid fa-user"></i> Sign In</a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <?php include 'includes/promo_inbox.php'; ?>

        <!-- Page Hero -->
        <div class="page-hero">
            <h1>Contactez-nous</h1>
            <p>Une question ? Un projet de voyage ? Nous sommes là pour vous répondre.</p>
        </div>

        <!-- Message de succès -->
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div style="max-width: 800px; margin: 20px auto; padding: 15px 25px; background: rgba(46, 204, 113, 0.2); border: 2px solid #2ecc71; border-radius: 12px; color: white; text-align: center;">
            <i class="fa-solid fa-check-circle" style="margin-right: 10px;"></i>
            Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.
        </div>
        <?php endif; ?>

        <!-- Contact Section -->
        <section style="display: flex; flex-wrap: wrap; justify-content: center; gap: 40px; padding: 0 50px 50px;">
            
            <!-- Form Card -->
            <div class="glass-card-item" style="flex: 1; min-width: 300px; max-width: 600px; padding: 40px; height: auto;">
                <h2 style="margin-bottom: 30px; font-size: 2rem; text-align: center;">Envoyez un message</h2>
                
                <form id="contactForm" action="contact.php" method="post" style="display: flex; flex-direction: column; gap: 20px;">
                    
                    <div class="form-group">
                        <label for="name" style="display: block; margin-bottom: 10px; color: #ddd;">Nom</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : ''; ?>"
                               style="width: 100%; padding: 15px; border-radius: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; outline: none;">
                    </div>

                    <div class="form-group">
                        <label for="email" style="display: block; margin-bottom: 10px; color: #ddd;">Email</label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?>"
                               style="width: 100%; padding: 15px; border-radius: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; outline: none;">
                    </div>

                    <div class="form-group">
                        <label for="message" style="display: block; margin-bottom: 10px; color: #ddd;">Message</label>
                        <textarea id="message" name="message" rows="5" required style="width: 100%; padding: 15px; border-radius: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; outline: none; resize: vertical;"></textarea>
                    </div>

                    <button type="submit" class="glass-btn-action" style="padding: 15px; font-size: 1.1rem; margin-top: 10px; cursor: pointer;">
                        Envoyer <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </div>

            <!-- Map Card -->
            <div class="glass-card-item" style="flex: 1; min-width: 300px; max-width: 600px; height: auto; padding: 0; min-height: 400px; border-radius: 20px; overflow: hidden;">
                <div id="map" style="height: 100%; width: 100%;"></div>
            </div>

        </section>

        <!-- Additional Contact Info Section -->
        <section style="display: flex; flex-wrap: wrap; justify-content: center; gap: 40px; padding: 0 50px 50px;">
            
            <!-- Direct Contact Info -->
            <div class="glass-card-item" style="flex: 1; min-width: 300px; max-width: 400px; padding: 30px;">
                <h3 style="margin-bottom: 25px; font-size: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 15px;">
                    <i class="fa-solid fa-address-card" style="color: #3498db; margin-right: 10px;"></i> Coordonnées
                </h3>
                
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="background: rgba(52, 152, 219, 0.2); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-phone" style="color: #3498db;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.8rem; color: #aaa;">Téléphone</div>
                            <div style="font-size: 1.1rem; font-weight: 600;">+33 1 23 45 67 89</div>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="background: rgba(46, 204, 113, 0.2); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-envelope" style="color: #2ecc71;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.8rem; color: #aaa;">Email</div>
                            <div style="font-size: 1.1rem; font-weight: 600;">contact@earth-voyage.com</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="background: rgba(231, 76, 60, 0.2); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-location-dot" style="color: #e74c3c;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.8rem; color: #aaa;">Adresse</div>
                            <div style="font-size: 1.1rem; font-weight: 600;">123 Avenue des Champs-Élysées, Paris</div>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 30px;">
                    <h4 style="margin-bottom: 15px; font-size: 1.1rem;">Suivez-nous</h4>
                    <div style="display: flex; gap: 15px;">
                        <a href="#" style="background: rgba(255,255,255,0.1); width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; transition: 0.3s;" onmouseover="this.style.background='#3b5998'" onmouseout="this.style.background='rgba(255,255,255,0.1)'"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" style="background: rgba(255,255,255,0.1); width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; transition: 0.3s;" onmouseover="this.style.background='#C13584'" onmouseout="this.style.background='rgba(255,255,255,0.1)'"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" style="background: rgba(255,255,255,0.1); width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; transition: 0.3s;" onmouseover="this.style.background='#1DA1F2'" onmouseout="this.style.background='rgba(255,255,255,0.1)'"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" style="background: rgba(255,255,255,0.1); width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; transition: 0.3s;" onmouseover="this.style.background='#0077b5'" onmouseout="this.style.background='rgba(255,255,255,0.1)'"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="glass-card-item" style="flex: 2; min-width: 300px; max-width: 800px; padding: 30px;">
                <h3 style="margin-bottom: 25px; font-size: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 15px;">
                    <i class="fa-solid fa-circle-question" style="color: #f1c40f; margin-right: 10px;"></i> Questions Fréquentes
                </h3>

                <div class="faq-accordion" style="display: flex; flex-direction: column; gap: 15px;">
                    <details style="background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                        <summary style="padding: 15px; cursor: pointer; font-weight: 600; display: flex; align-items: center; justify-content: space-between;">
                            Comment modifier ma réservation ?
                            <i class="fa-solid fa-chevron-down" style="font-size: 0.8rem;"></i>
                        </summary>
                        <div style="padding: 15px; border-top: 1px solid rgba(255,255,255,0.1); color: #ddd; line-height: 1.6;">
                            Vous pouvez modifier votre réservation directement depuis votre espace client dans la section "Mes Vols" ou "Mes Croisières". Certaines modifications peuvent entraîner des frais selon les conditions de votre billet.
                        </div>
                    </details>

                    <details style="background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                        <summary style="padding: 15px; cursor: pointer; font-weight: 600; display: flex; align-items: center; justify-content: space-between;">
                            Quels documents sont nécessaires pour voyager ?
                            <i class="fa-solid fa-chevron-down" style="font-size: 0.8rem;"></i>
                        </summary>
                        <div style="padding: 15px; border-top: 1px solid rgba(255,255,255,0.1); color: #ddd; line-height: 1.6;">
                            Pour la plupart des destinations internationales, un passeport valide au moins 6 mois après la date de retour est requis. Vérifiez également les exigences de visa spécifiques pour votre destination sur notre page "Informations Voyage".
                        </div>
                    </details>

                    <details style="background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                        <summary style="padding: 15px; cursor: pointer; font-weight: 600; display: flex; align-items: center; justify-content: space-between;">
                            Politique de remboursement
                            <i class="fa-solid fa-chevron-down" style="font-size: 0.8rem;"></i>
                        </summary>
                        <div style="padding: 15px; border-top: 1px solid rgba(255,255,255,0.1); color: #ddd; line-height: 1.6;">
                            Les remboursements dépendent du type de billet acheté. Les billets "Flex" sont généralement remboursables à 100% jusqu'à 24h avant le départ, tandis que les billets "Eco" peuvent ne pas être remboursables.
                        </div>
                    </details>
                </div>
            </div>

        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Paris Coordinates
            const map = L.map('map').setView([48.8566, 2.3522], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.marker([48.8566, 2.3522]).addTo(map)
                .bindPopup('<b>Earth Voyage</b><br>Agence de Paris.')
                .openPopup();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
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
                   if(profileModal) profileModal.classList.remove('active');
                    const changeNameForm = document.getElementById('changeNameForm');
                    const changePassForm = document.getElementById('changePassForm');
                    const profileMainActions = document.getElementById('profileMainActions');
                    if(changeNameForm) changeNameForm.style.display = 'none';
                    if(changePassForm) changePassForm.style.display = 'none';
                    if(profileMainActions) profileMainActions.style.display = 'block';
                });
            }
        });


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


