<?php
session_start();
require_once 'db_config.php';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Helpers (Duplicated from voyage.php for consistency)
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
            'amsterdam' => 'https://images.unsplash.com/photo-1580537659462-b2683433e565?q=80&w=3840&auto=format&fit=crop',
            'bali' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=3840&auto=format&fit=crop',
            'cancun' => 'https://images.unsplash.com/photo-1552074291-ad4df87e04dd?q=80&w=2000&auto=format&fit=crop',
            'hanoi' => 'https://images.unsplash.com/photo-1555921015-5532091f6026?q=80&w=2000&auto=format&fit=crop',
            'iceland' => 'https://images.unsplash.com/photo-1476610182048-b716b8518aae?q=80&w=2000&auto=format&fit=crop',
            'kyoto' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?q=80&w=2000&auto=format&fit=crop',
            'lisbonne' => 'https://images.unsplash.com/photo-1555881400-74d7acaacd81?q=80&w=2000&auto=format&fit=crop',
            'marrakech' => 'https://images.unsplash.com/photo-1597211833777-14828784dc92?q=80&w=2000&auto=format&fit=crop',
            'prague' => 'https://images.unsplash.com/photo-1519677100203-a0e668c92439?q=80&w=2000&auto=format&fit=crop',
            'santorin' => 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?q=80&w=2000&auto=format&fit=crop',
            'seoul' => 'https://images.unsplash.com/photo-1633934542385-d72b2605f15d?q=80&w=2835&auto=format&fit=crop',
            'venise' => 'https://images.unsplash.com/photo-1514890547357-a9ee288728e0?q=80&w=2000&auto=format&fit=crop'
        ];
        return isset($images[$nom]) ? $images[$nom] : 'placeholder.jpg';
    }

    function getPriceForDestination($nom) {
        $nom = strtolower(trim($nom));
        $prices = [
            'paris' => 450,
            'berlin' => 380,
            'rio de janeiro' => 1400,
            'tokyo' => 1800,
            'londres' => 350,
            'london' => 350,
            'bangkok' => 950,
            'rome' => 420,
            'sydney' => 2100,
            'new york' => 1100,
            'barcelone' => 299,
            'moscou' => 600,
            'pékin' => 1300,
            'pekin' => 1300,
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
            'séoul' => 1400,
            'seoul' => 1400,
            'sé©oul' => 1400
        ];
        return isset($prices[$nom]) ? $prices[$nom] : 1000;
    }

    // Get ID
    if (!isset($_GET['id'])) {
        header("Location: news.php");
        exit;
    }
    $id = $_GET['id'];

    // Query Details
    $stmt = $conn->prepare("SELECT 
        destination.id_destination,
        destination.nom, 
        destination.pays, 
        destination.description, 
        destination.climat, 
        GROUP_CONCAT(activité.type SEPARATOR ', ') AS activites
    FROM destination destination
    LEFT JOIN activité ON destination.id_destination = activité.id_destination
    WHERE destination.id_destination = :id
    GROUP BY destination.id_destination");
    
    $stmt->execute(['id' => $id]);
    $destination = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$destination) {
        header("Location: news.php");
        exit;
    }

    $img = getImageForDestination($destination['nom']);
    $price = getPriceForDestination($destination['nom']);

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exploration - <?php echo htmlspecialchars($destination['nom']); ?></title>
    
    <!-- Flygo Style -->
    <link rel="stylesheet" href="css/style_flygo.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        .details-container {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            z-index: 10;
            position: relative;
        }
        
        .details-left {
            flex: 2;
            min-width: 300px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            color: white;
            border: 1px solid rgba(255,255,255,0.2);
            animation: fadeIn 0.8s ease;
        }

        .details-right {
            flex: 1;
            min-width: 300px;
        }

        .booking-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            position: sticky;
            top: 100px;
            color: #333;
            transform: translateY(20px);
            animation: slideUp 0.8s ease forwards;
        }

        .dest-title {
            font-size: 3rem;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #fff, #3498db);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .badge-weather {
            background: rgba(52, 152, 219, 0.3);
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .trip-type-label {
            display: block;
            background: #f8f9fa;
            border: 2px solid #eee;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .trip-type-label:hover {
            border-color: #3498db;
        }

        .trip-type-label input:checked + div {
            color: #2980b9;
        }
        
        .trip-type-label input:checked + div .check-icon {
            opacity: 1;
        }

        /* Weather Map Widget Placeholder */
        .weather-map-mock {
            height: 200px;
            background: rgba(0,0,0,0.3);
            border-radius: 15px;
            margin-top: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.7);
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            .details-container {
                flex-direction: column;
                gap: 24px;
                padding: 20px 16px;
            }
            .details-left,
            .details-right {
                min-width: 100%;
                width: 100%;
            }
            .details-left {
                padding: 24px 16px;
            }
            .booking-card {
                position: static;
                padding: 24px 16px;
            }
            .dest-title {
                font-size: 2rem;
            }
        }

        @media (max-width: 480px) {
            .dest-title {
                font-size: 1.6rem;
            }
            .details-left {
                padding: 20px 12px;
            }
            .booking-card {
                padding: 20px 12px;
            }
        }
    </style>
</head>
<body>

    <!-- Background -->
    <div class="bg-image" style="background-image: url('<?php echo (strpos($img, 'http') === 0) ? $img : "img/" . $img; ?>');"></div>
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
                    <?php if(isset($_SESSION['user'])): ?>
                        <i class="fa-solid fa-circle" style="color: #2ecc71; font-size: 10px; margin-right: 5px;"></i>
                        <a href="dashboard.php" style="color: white; text-decoration: none; font-weight: 700;">Hello, <?php echo htmlspecialchars($_SESSION['user']); ?> !</a>
                    <?php else: ?>
                        <i class="fa-solid fa-circle" style="color: #e74c3c; font-size: 10px; margin-right: 5px;"></i>
                        <a href="login.php" style="color:white;"><i class="fa-solid fa-user"></i> Sign In</a>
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

        <!-- Main Content -->
        <div class="details-container">
            
            <div class="details-left">
                <a href="news.php" style="color: rgba(255,255,255,0.7); text-decoration: none; display: inline-block; margin-bottom: 20px;">
                    <i class="fa-solid fa-arrow-left"></i> Retour \u00e0 l'accueil
                </a>
                
                <h1 class="dest-title"><?php echo htmlspecialchars($destination['nom']); ?></h1>
                
                <div class="badge-weather">
                    <i class="fa-solid fa-cloud-sun-rain"></i>
                    <?php echo htmlspecialchars($destination['climat']); ?>
                </div>

                <div style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 40px; opacity: 0.9;">
                    <?php echo nl2br(htmlspecialchars($destination['description'])); ?>
                </div>

                <h3 style="margin-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.3); padding-bottom: 10px; display:inline-block;">Activités Incluses</h3>
                <ul style="list-style: none; display: flex; flex-wrap: wrap; gap: 15px;">
                    <?php 
                        if(!empty($destination['activites'])){
                            $activities = explode(', ', $destination['activites']);
                            foreach($activities as $act){
                                echo '<li style="background:rgba(255,255,255,0.2); padding: 8px 16px; border-radius:30px;"><i class="fa-solid fa-check" style="color:#2ecc71;"></i> '.htmlspecialchars($act).'</li>';
                            }
                        } else {
                            echo "<li>Exploration libre</li>";
                        }
                    ?>
                </ul>

                <!-- Dynamic Weather Info (JS will fill this) -->
                <div id="weather-details" style="margin-top: 40px; background: rgba(0,0,0,0.2); padding: 20px; border-radius: 15px;">
                    <i class="fa-solid fa-spinner fa-spin"></i> Chargement Météo...
                </div>
            </div>

            <div class="details-right">
                <div class="booking-card">
                    <h2 style="margin-bottom: 20px; font-size: 1.5rem;">Réserver votre voyage</h2>
                    
                    <div style="font-size: 2.5rem; font-weight: 800; color: #2c3e50; margin-bottom: 20px;">
                        <?php echo $price; ?> € <span style="font-size: 1rem; color: #7f8c8d; font-weight:400;">/ pers</span>
                    </div>

                    <form action="ajouter_panier.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($destination['id_destination']); ?>">
                        <input type="hidden" name="nom" value="<?php echo htmlspecialchars($destination['nom']); ?>">
                        <input type="hidden" name="prix" value="<?php echo $price; ?>">
                        <input type="hidden" name="img" value="<?php echo htmlspecialchars($img); ?>">

                        <label style="display:block; margin-bottom:10px; font-weight:600;">Type de Voyage</label>
                        
                        <label class="trip-type-label">
                            <input type="radio" name="type_voyage" value="Aller-Retour" checked style="display:none;">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div>
                                    <div style="font-weight: 700;">Vol A/R + Hôtel</div>
                                    <div style="font-size: 0.8rem; color: #7f8c8d;">Formule classique</div>
                                </div>
                                <i class="fa-solid fa-plane check-icon" style="font-size: 1.2rem; opacity: 0.3;"></i>
                            </div>
                        </label>

                        <label class="trip-type-label">
                            <input type="radio" name="type_voyage" value="Croisière" style="display:none;">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div>
                                    <div style="font-weight: 700;">Croisière de Luxe</div>
                                    <div style="font-size: 0.8rem; color: #7f8c8d;">Navire tout inclus</div>
                                </div>
                                <i class="fa-solid fa-ship check-icon" style="font-size: 1.2rem; opacity: 0.3;"></i>
                            </div>
                        </label>

                        <!-- Nouvelles Options: Départ & Dates -->
                        <div style="margin-top: 20px;">
                            <label style="display:block; margin-bottom:10px; font-weight:600;">Nombre de Voyageurs</label>
                            <div style="display:flex; align-items:center; gap:10px; margin-bottom:15px;">
                                <button type="button" onclick="document.getElementById('travelQty').stepDown()" style="width:40px; height:40px; border-radius:10px; border:1px solid #ddd; background:white; cursor:pointer; font-size:1.2rem;">-</button>
                                <input type="number" id="travelQty" name="quantite" value="1" min="1" max="20" style="width:60px; text-align:center; padding:10px; border:2px solid #eee; border-radius:10px; font-weight:bold; font-size:1.1rem; outline:none;" readonly>
                                <button type="button" onclick="document.getElementById('travelQty').stepUp()" style="width:40px; height:40px; border-radius:10px; border:1px solid #ddd; background:white; cursor:pointer; font-size:1.2rem;">+</button>
                            </div>

                            <label style="display:block; margin-bottom:10px; font-weight:600;">Ville de Départ</label>
                            <select name="ville_depart" style="width:100%; padding:12px; border:2px solid #eee; border-radius:10px; font-family:inherit; margin-bottom:15px; background:#f9f9f9;">
                                <option value="Paris (CDG)">Paris (CDG)</option>
                                <option value="Lyon (LYS)">Lyon (LYS)</option>
                                <option value="Marseille (MRS)">Marseille (MRS)</option>
                                <option value="Bordeaux (BOD)">Bordeaux (BOD)</option>
                                <option value="Nice (NCE)">Nice (NCE)</option>
                                <option value="Bruxelles (BRU)">Bruxelles (BRU)</option>
                                <option value="Genève (GVA)">Genève (GVA)</option>
                                <optgroup label="Antilles Françaises">
                                    <option value="Pointe-à-Pitre (PTP)">Pointe-à-Pitre (Guadeloupe)</option>
                                    <option value="Fort-de-France (FDF)">Fort-de-France (Martinique)</option>
                                    <option value="Saint-Martin (SFG)">Saint-Martin (SFG)</option>
                                </optgroup>
                            </select>

                            <label style="display:block; margin-bottom:10px; font-weight:600;">Dates Disponibles</label>
                            <select name="date_depart" style="width:100%; padding:12px; border:2px solid #eee; border-radius:10px; font-family:inherit; margin-bottom:15px; background:#f9f9f9;">
                                <?php 
                                    // Génération de dates futures réalistes
                                    $months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
                                    for ($i = 1; $i <= 6; $i++) {
                                        $timestamp = strtotime("+$i weeks next Friday");
                                        $dateStr = date('d', $timestamp) . ' ' . $months[date('n', $timestamp)-1] . ' ' . date('Y', $timestamp);
                                        echo "<option value=\"$dateStr\">$dateStr</option>";
                                    }
                                ?>
                            </select>
                        </div>

                        <button type="submit" class="glass-btn-action" style="width: 100%; margin-top: 20px; padding: 15px; font-size: 1.1rem; border-radius: 12px; background: linear-gradient(135deg, #0984e3, #6c5ce7); color: white; font-weight: bold; border: none; cursor: pointer; box-shadow: 0 4px 15px rgba(9, 132, 227, 0.3);">
                            Ajouter au panier
                        </button>
                    </form>
                    
                    <div style="margin-top: 20px; color: #7f8c8d; font-size: 0.8rem; text-align: center;">
                        <i class="fa-solid fa-shield-halved"></i> Paiement 100% Sécurisé
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Weather Script -->
    <script>
        const city = "<?php echo htmlspecialchars($destination['nom']); ?>";
        const weatherDiv = document.getElementById('weather-details');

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

        async function fetchWeather() {
            try {
                // Geocoding
                const geoRes = await fetch(`https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(city)}&count=1&language=fr&format=json`);
                const geoData = await geoRes.json();
                
                if(geoData.results && geoData.results.length > 0) {
                    const { latitude, longitude } = geoData.results[0];
                    
                    // Forecast
                    const weatherRes = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current_weather=true&daily=temperature_2m_max,temperature_2m_min&timezone=auto`);
                    const wData = await weatherRes.json();
                    
                    if(wData.current_weather) {
                        const temp = wData.current_weather.temperature;
                        const wind = wData.current_weather.windspeed;
                        
                        weatherDiv.innerHTML = `
                            <h4 style="margin-bottom:10px;"><i class="fa-solid fa-satellite-dish"></i> Météo en direct</h4>
                            <div style="display:flex; gap:30px; align-items:center;">
                                <div style="font-size:2rem; font-weight:bold;">${temp}°C</div>
                                <div>
                                    <div><i class="fa-solid fa-wind"></i> Vent: ${wind} km/h</div>
                                    <div style="color:rgba(255,255,255,0.7); font-size:0.9rem;">Données Open-Meteo</div>
                                </div>
                            </div>
                        `;
                    }
                } else {
                    weatherDiv.innerHTML = "Météo indisponible pour cette destination.";
                }
            } catch (e) {
                console.error(e);
                weatherDiv.innerHTML = "Erreur de chargement météo.";
            }
        }
        
        fetchWeather();
        
        // Custom Radio styling logic
        document.querySelectorAll('input[name="type_voyage"]').forEach(radio => {
            radio.addEventListener('change', function() {
                // Reset all icons opacity
                document.querySelectorAll('.check-icon').forEach(i => i.style.opacity = '0.3');
                document.querySelectorAll('.trip-type-label').forEach(l => l.style.borderColor = '#eee');
                
                // Highlight selected
                if(this.checked) {
                    const container = this.closest('.trip-type-label');
                    container.style.borderColor = '#3498db';
                    container.querySelector('.check-icon').style.opacity = '1';
                    container.querySelector('.check-icon').style.color = '#3498db';
                }
            });
        });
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

