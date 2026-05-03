<?php
// Fichier voyage.php
session_start();
require_once 'db_config.php';

// Adaptation pour conserver la variable $conn en PDO
// (Si db_config.php crée un $conn en mysqli, on le ferme et on recrée un PDO avec les mêmes infos)
// Mais le plus propre est d'utiliser les variables $host, $dbname... définies dans db_config.php

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Mappage manuel des images (car pas dans la BDD)
    function getImageForDestination($nom) {
        $nom = strtolower(trim($nom));
        $images = [
            'paris' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?q=80&w=2946&auto=format&fit=crop',
            'berlin' => 'https://images.unsplash.com/photo-1560969184-10fe8719e047?q=80&w=3840&auto=format&fit=crop',
            'rio de janeiro' => 'https://images.unsplash.com/photo-1483729558449-99ef09a8c325?q=80&w=3840&auto=format&fit=crop',
            'tokyo' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?q=80&w=2940&auto=format&fit=crop',
            'londres' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?q=80&w=2940&auto=format&fit=crop',
            'bangkok' => 'https://images.unsplash.com/photo-1508009603885-50cf7c579365?q=80&w=2000&auto=format&fit=crop',
            'rome' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?q=80&w=2000&auto=format&fit=crop',
            'sydney' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?q=80&w=2940&auto=format&fit=crop',
            'new york' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?q=80&w=2940&auto=format&fit=crop',
            'barcelone' => 'https://images.unsplash.com/photo-1583422409516-2895a77efded?q=80&w=2940&auto=format&fit=crop',
            'moscou' => 'https://images.unsplash.com/photo-1513326738677-b964603b136d?q=80&w=2000&auto=format&fit=crop',
            'pékin' => 'https://images.unsplash.com/photo-1508804185872-d7badad00f7d?q=80&w=2940&auto=format&fit=crop',
            'pekin' => 'https://images.unsplash.com/photo-1508804185872-d7badad00f7d?q=80&w=2940&auto=format&fit=crop',
            'le caire' => 'https://images.unsplash.com/photo-1572252009289-9d53c6d99a89?q=80&w=2000&auto=format&fit=crop',
            'istanbul' => 'https://images.unsplash.com/photo-1524231757912-21f4fe4a7260?q=80&w=2939&auto=format&fit=crop',
            'los angeles' => 'https://images.unsplash.com/photo-1534190760961-74e8c1c5c3da?q=80&w=2940&auto=format&fit=crop',
            'le cap' => 'https://images.unsplash.com/photo-1580060839134-75a5edca2e99?q=80&w=3840&auto=format&fit=crop',
            'dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea904ac66de?q=80&w=2849&auto=format&fit=crop',
            'maldives' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?q=80&w=2665&auto=format&fit=crop',
            'amsterdam' => 'https://images.unsplash.com/photo-1512470876302-6a7a19594863?q=80&w=2000&auto=format&fit=crop',
            'bali' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=3840&auto=format&fit=crop',
            'cancun' => 'https://images.unsplash.com/photo-1552074291-ad4df87e04dd?q=80&w=2000&auto=format&fit=crop',
            'hanoi' => 'https://images.unsplash.com/photo-1555921015-5532091f6026?q=80&w=2000&auto=format&fit=crop',
            'iceland' => 'https://images.unsplash.com/photo-1476610182048-b716b8518aae?q=80&w=2000&auto=format&fit=crop',
            'kyoto' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?q=80&w=2000&auto=format&fit=crop',
            'lisbonne' => 'https://images.unsplash.com/photo-1555881400-74d7acaacd81?q=80&w=2000&auto=format&fit=crop',
            'marrakech' => 'https://images.unsplash.com/photo-1597211833777-14828784dc92?q=80&w=2000&auto=format&fit=crop',
            'prague' => 'https://images.unsplash.com/photo-1519677100203-a0e668c92439?q=80&w=2000&auto=format&fit=crop',
            'santorin' => 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?q=80&w=2000&auto=format&fit=crop',
            'amsterdam' => 'https://images.unsplash.com/photo-1580537659462-b2683433e565?q=80&w=3840&auto=format&fit=crop',
            'seoul' => 'https://images.unsplash.com/photo-1633934542385-d72b2605f15d?q=80&w=2835&auto=format&fit=crop',
            'venise' => 'https://images.unsplash.com/photo-1514890547357-a9ee288728e0?q=80&w=2000&auto=format&fit=crop'
        ];
        
        // Debug fallback: check if file exists, else use placeholder
        $imageName = isset($images[$nom]) ? $images[$nom] : 'placeholder.jpg';
        return $imageName;
    }

    // Fonction pour simuler des prix (car pas dans la BDD)
    function getPriceForDestination($nom) {
        $nom = strtolower(trim($nom));
        $prices = [
            'paris' => 450,
            'berlin' => 380,
            'rio de janeiro' => 1400,
            'tokyo' => 1800,
            'londres' => 350,
            'bangkok' => 950,
            'rome' => 420,
            'sydney' => 2100,
            'new york' => 1100,
            'barcelone' => 299,
            'moscou' => 600,
            'pé©kin' => 1300,
            'le caire' => 550,
            'istanbul' => 480,
            'los angeles' => 1250,
            'dubai' => 1100,
            'santorin' => 850,
            'bali' => 950,
            'le cap' => 1050,
            'kyoto' => 1600,
            'marrakech' => 450,
            'maldives' => 1800,
            'amsterdam' => 320,
            'prague' => 280,
            'venise' => 410,
            'lisbonne' => 340,
            'hanoi' => 890,
            'reykjavik' => 1300,
            'cancun' => 1150,
            'sé©oul' => 1400
        ];
        return isset($prices[$nom]) ? $prices[$nom] : 999;
    }

    // Vé©rifier si une recherche a é©té© soumise
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = '%' . $_GET['search'] . '%';
        
        // Note: Table Activité avec accent, et pas de colonne image
        $stmt = $conn->prepare("SELECT 
            destination.id_destination,
            destination.nom, 
            destination.pays, 
            destination.description, 
            destination.climat, 
            destination.image,
            GROUP_CONCAT(activité.type SEPARATOR ', ') AS activites
        FROM destination destination
        LEFT JOIN activité ON destination.id_destination = activité.id_destination
        WHERE destination.pays LIKE :search OR destination.nom LIKE :search
        GROUP BY destination.id_destination
        ORDER BY destination.nom ASC;");
        
        $stmt->bindParam(':search', $search, PDO::PARAM_STR);
        $stmt->execute();
    } else {
        // Si aucune recherche, afficher toutes les destinations
        $stmt = $conn->prepare("SELECT 
            destination.id_destination,
            destination.nom, 
            destination.pays, 
            destination.description, 
            destination.climat, 
            destination.image,
            GROUP_CONCAT(activité.type SEPARATOR ', ') AS activites
        FROM destination destination
        LEFT JOIN activité ON destination.id_destination = activité.id_destination
        GROUP BY destination.id_destination
        ORDER BY destination.nom ASC;");
        
        $stmt->execute();
    }
    
    $destinations = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Earth - Nos Destinations</title>
    
    <!-- Style Flygo -->
    <link rel="stylesheet" href="css/style_flygo.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

    <!-- Background -->
    <div class="bg-image" style="background-image: url('https://images.unsplash.com/photo-1476610182048-b716b8518aae?q=80&w=3840&auto=format&fit=crop');"></div>
    <div class="bg-overlay"></div>

    <!-- Main Scrollable Container -->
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
                <a href="panier.php" title="Voir mon panier" style="color: white; text-decoration: none; position: relative; margin-right: 20px;">
                    <i class="fa-solid fa-cart-shopping" style="font-size: 1.2rem;"></i>
                    <span id="cart-count" style="background: #f1c40f; color: #333; border-radius: 50%; padding: 2px 6px; font-size: 0.7rem; position: absolute; top: -8px; right: -8px; font-weight: bold;">
                        <?php echo isset($_SESSION['panier']) ? count($_SESSION['panier']) : 0; ?>
                    </span>
                </a>
                <div class="user-greeting">
                    <?php if(isset($_SESSION['user'])): ?>
                        <i class="fa-solid fa-circle" style="color: #2ecc71; font-size: 10px; margin-right: 5px;"></i>
                        <a href="dashboard.php" style="color: white; text-decoration: none; font-weight: 700;">Hello, <?php echo htmlspecialchars($_SESSION['user']); ?> !</a>
                    <?php else: ?>
                        <i class="fa-solid fa-circle" style="color: #e74c3c; font-size: 10px; margin-right: 5px;"></i>
                        <a href="login.php" title="Connexion"><i class="fa-solid fa-user"></i> Sign In</a>
                    <?php endif; ?>
                    
                    <a href="panier.php" title="Panier" style="margin-left: 15px; color: white;">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span style="font-size: 0.8rem; background: #e74c3c; padding: 2px 6px; border-radius: 50%;">
                            <?php echo isset($_SESSION['panier']) ? count($_SESSION['panier']) : 0; ?>
                        </span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Page Hero -->
        <div class="page-hero">
            <h1>Explorez Le Monde</h1>
            <p>Découvrez nos destinations de rêve et préparez votre prochaine aventure.</p>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="voyage.php" class="search-container-glass">
            <input type="text" name="search" class="search-input" placeholder="Rechercher une destination..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit" class="search-btn">
                <i class="fa-solid fa-search"></i>
            </button>
        </form>

        <!-- Glass Grid -->
        <section class="glass-grid">
            
            <!-- Widget Offres -->
            <div class="special-offer-glass">
                <div style="flex:1;">
                    <h2 style="margin-bottom: 10px; font-weight:800; font-size:1.8rem;"><i class="fa-solid fa-bolt"></i> Offres Spéciales</h2>
                    <p style="opacity:0.8;">Découvrez nos packs exclusifs à prix réduit !</p>
                </div>
                <div style="display:flex; gap:20px; flex-wrap:wrap;">
                     <div class="offer-badge" style="background:rgba(255,255,255,0.2); padding:10px 20px; border-radius:10px;">
                        <strong>Barcelone</strong> <br> <span style="color:#f1c40f;">299€</span>
                     </div>
                     <div class="offer-badge" style="background:rgba(255,255,255,0.2); padding:10px 20px; border-radius:10px;">
                        <strong>Croisière</strong> <br> <span style="color:#f1c40f;">1299€</span>
                     </div>
                </div>
            </div>

            <?php if (!empty($destinations)): ?>
                <?php foreach ($destinations as $destination): ?>
                    <?php 
                        $imageFile = !empty($destination['image']) && $destination['image'] !== 'placeholder.jpg' 
                                     ? $destination['image'] 
                                     : getImageForDestination($destination['nom']); 
                        $price = getPriceForDestination($destination['nom']);
                    ?>
                    
                    <div class="glass-card-item">
                        <div style="background-image: url('<?php echo (strpos($imageFile, 'http') === 0) ? $imageFile : "img/" . $imageFile; ?>'); height:200px; background-size:cover; background-position:center; border-radius: 12px 12px 0 0;"></div>
                        
                        <div class="glass-card-content">
                            <div class="glass-card-meta">
                                <span><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($destination['nom']); ?></span>
                                <span class="glass-card-price"><?php echo $price; ?> €</span>
                            </div>
                            
                            <p style="font-size: 0.85rem; color: #ddd; margin-bottom: 15px; flex:1; line-height: 1.5;">
                                <?php echo htmlspecialchars($destination['description']); ?>
                            </p>
                            
                            <div style="font-size: 0.8rem; margin-bottom: 15px; color: #aaa;">
                                <i class="fa-solid fa-cloud-sun"></i> <?php echo htmlspecialchars($destination['climat']); ?>
                                <!-- Weather Widget Placeholder -->
                                <span class="weather-widget" data-city="<?php echo htmlspecialchars($destination['nom']); ?>" style="margin-left:10px; color:#3498db;"></span>
                            </div>

                            <a href="details.php?id=<?php echo $destination['id_destination']; ?>" 
                               class="glass-btn-action" 
                               style="width:100%; cursor:pointer; margin-top:auto; display:block; text-align:center; text-decoration:none;">
                                Voir détails & Réserver
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                    <h3>Aucune destination trouvée :/</h3>
                </div>
            <?php endif; ?>

        </section>
        
        <br><br>
    </div>

    <!-- Weather API Integration -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const weatherWidgets = document.querySelectorAll('.weather-widget');
            
            weatherWidgets.forEach(async (widget) => {
                const city = widget.getAttribute('data-city');
                if(!city) return;

                try {
                    // 1. Geocoding
                    const geoRes = await fetch(`https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(city)}&count=1&language=fr&format=json`);
                    const geoData = await geoRes.json();
                    
                    if(geoData.results && geoData.results.length > 0) {
                        const { latitude, longitude } = geoData.results[0];
                        
                        // 2. Weather
                        const weatherRes = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current_weather=true`);
                        const weatherData = await weatherRes.json();
                        
                        if(weatherData.current_weather) {
                            const temp = weatherData.current_weather.temperature;
                            widget.innerHTML = `<i class="fa-solid fa-temperature-half"></i> ${temp}°C`;
                        }
                    }
                } catch (e) {
                    console.error("Weather API Error:", e);
                }
            });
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

