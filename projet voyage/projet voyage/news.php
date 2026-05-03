<?php
// news.php
session_start();
require_once 'db_config.php';

// Connexion pour news.php qui utilisait mysqli procedural avant
// Si db_config.php ne crée pas $conn, on le crée ici
if (!isset($conn)) {
    $conn = new mysqli($host, $username, $password, $dbname); $conn->set_charset('utf8mb4');
    if ($conn->connect_error) {
        die("Erreur de connexion : " . $conn->connect_error);
    }
}
// Fin de la connexion

// Récupérer les destinations (si nécessaire pour un widget, sinon on peut laisser)
$sql = "SELECT * FROM destination ORDER BY rand() LIMIT 5"; 
$result = $conn->query($sql);
$destinations = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $destinations[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Earth Voyage - Agence de Voyage</title>

    <!-- Google Fonts: Permanent Marker + Fira Code -->
    <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Fira+Code:wght@300;400;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Main Style -->
    <link rel="stylesheet" href="css/style_flygo.css">

    <!-- Scripts -->
    <script src="js/carrousel.jv.js" defer></script>
</head>
<body>
    <!-- Noise Overlay -->
    <div class="noise-overlay"></div>

    <!-- Loading Screen -->
    <div id="loader" class="loader-overlay">
        <!-- Ocean Waves Container -->
        <div class="ocean-container">
            <div class="wave"></div>
        </div>
        
        <!-- Sky/Air Container -->
        <div class="sky-container">
            <div class="cloud cloud1"></div>
            <div class="cloud cloud2"></div>
            <div class="cloud cloud3"></div>
            <div class="cloud cloud4"></div>
        </div>
        
        <div class="loader-text">EARTH TRAVEL</div>
        <div class="loader-subtext">Croisières & Vols</div>
    </div>
    <script>
        (function() {
            function hideLoader() {
                var l = document.getElementById('loader');
                if (l) l.classList.add('hidden');
            }
            setTimeout(hideLoader, 2500);
        })();
    </script>

    <!-- Background Image -->
    <div class="bg-image" style="background-image: url('https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=3840&auto=format&fit=crop');"></div>
    <div class="bg-overlay"></div>

    <!-- Layout Container -->
    <div class="main-container">

        <!-- Header / Navbar -->
        <header class="navbar">
            <div class="logo" style="display: flex; align-items: center; gap: 15px;">
                <a href="../../index.php?page=portfolio" title="Retour au Portfolio" style="color: white; text-decoration: none; display: flex; align-items: center; padding: 8px 15px; background: rgba(255,255,255,0.1); border-radius: 8px; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                    <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i>
                    <span style="font-size: 0.9rem;">Portfolio</span>
                </a>
                 <span style="font-weight: 800; font-size: 1.8rem; color: white; letter-spacing: 1px;">EARTH TRAVEL</span>
            </div>
            
            <nav class="nav-links">
                <a href="news.php" class="active">News</a>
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
                <!-- User Greeting / Login -->
                <div class="user-greeting">
                    <?php if(isset($_SESSION['user'])): ?>
                            <i class="fa-solid fa-circle" style="color: #2ecc71; font-size: 10px; margin-right: 5px;"></i>
                            <a href="dashboard.php" style="color: white; text-decoration: none; font-weight: 700;">Hello, <?php echo htmlspecialchars($_SESSION['user']); ?> !</a>
                    <?php else: ?>
                        <i class="fa-solid fa-circle" style="color: #e74c3c; font-size: 10px; margin-right: 5px;"></i>
                        <a href="login.php">Hello, Sign In !</a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <?php include 'includes/promo_inbox.php'; ?>

        <!-- Main Content -->
        <div style="padding: 100px 50px 50px; flex: 1;">
            
            <div style="text-align: center; margin-bottom: 50px; animation: fadeIn 1s ease;">
                <h1 style="font-size: 3.5rem; font-weight: 800; margin-bottom: 10px; text-shadow: 0 4px 10px rgba(0,0,0,0.3);">L'Actualité du Voyage</h1>
                <p style="font-size: 1.2rem; opacity: 0.9;">Dernières nouvelles, conseils et inspirations pour vos prochaines aventures.</p>
            </div>

            <!-- Carousel Section -->
            <div style="max-width: 1400px; margin: 80px auto 0; padding:0 15px;">
                <h2 style="font-size: 2.5rem; margin-bottom: 50px; border-left: 5px solid #0984e3; padding-left: 15px;">Découvertes de la Semaine</h2>
                
                <div class="modern-carousel-container" style="position:relative; height: 550px; perspective: 2000px;">
                    <button class="carousel-nav-btn carousel-prev" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); z-index: 100; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; font-size: 1.3rem; box-shadow: 0 8px 25px rgba(0,0,0,0.3); transition: all 0.3s ease;"><i class="fa-solid fa-chevron-left"></i></button>
                    
                    <div class="carousel-track" style="position: relative; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                        
                        <!-- Card 1: Vietnam -->
                        <div class="carousel-card" data-index="0" style="position: absolute; width: 350px; height: 500px; background-image: url('https://images.unsplash.com/photo-1528127269322-539801943592?q=80&w=2674&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 25px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.5); cursor: pointer; transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);">
                            <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent 60%);"></div>
                            <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 30px;">
                                <span style="background: #e17055; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Asie</span>
                                <h3 style="margin: 15px 0 8px; font-size: 2rem; font-weight: 700;">Baie d'Halong</h3>
                                <p style="font-size: 1rem; margin-bottom: 15px; color: #dfe6e9; line-height: 1.6;">Croisière sur les eaux émeraude du Vietnam.</p>
                                <a href="vols.php" style="display: inline-block; color: white; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); padding: 10px 20px; border-radius: 25px; text-decoration: none; font-weight: 600; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s;">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>

                        <!-- Card 2: Maldives -->
                        <div class="carousel-card" data-index="1" style="position: absolute; width: 350px; height: 500px; background-image: url('https://images.unsplash.com/photo-1514282401047-d79a71a590e8?q=80&w=2674&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 25px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.5); cursor: pointer; transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);">
                            <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent 60%);"></div>
                            <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 30px;">
                                <span style="background: #0984e3; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Paradis</span>
                                <h3 style="margin: 15px 0 8px; font-size: 2rem; font-weight: 700;">Les Maldives</h3>
                                <p style="font-size: 1rem; margin-bottom: 15px; color: #dfe6e9; line-height: 1.6;">Luxe et détente absolue sur l'eau turquoise.</p>
                                <a href="vols.php" style="display: inline-block; color: white; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); padding: 10px 20px; border-radius: 25px; text-decoration: none; font-weight: 600; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s;">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>

                        <!-- Card 3: Machu Picchu -->
                        <div class="carousel-card" data-index="2" style="position: absolute; width: 350px; height: 500px; background-image: url('https://images.unsplash.com/photo-1587595431973-160d0d94add1?q=80&w=2674&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 25px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.5); cursor: pointer; transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);">
                            <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent 60%);"></div>
                            <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 30px;">
                                <span style="background: #6c5ce7; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Histoire</span>
                                <h3 style="margin: 15px 0 8px; font-size: 2rem; font-weight: 700;">Machu Picchu</h3>
                                <p style="font-size: 1rem; margin-bottom: 15px; color: #dfe6e9; line-height: 1.6;">Sur les traces mystérieuses des Incas.</p>
                                <a href="vols.php" style="display: inline-block; color: white; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); padding: 10px 20px; border-radius: 25px; text-decoration: none; font-weight: 600; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s;">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>

                        <!-- Card 4: Santorini -->
                        <div class="carousel-card" data-index="3" style="position: absolute; width: 350px; height: 500px; background-image: url('https://images.unsplash.com/photo-1533105079780-92b9be482077?q=80&w=2674&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 25px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.5); cursor: pointer; transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);">
                            <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent 60%);"></div>
                            <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 30px;">
                                <span style="background: #00b894; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Romance</span>
                                <h3 style="margin: 15px 0 8px; font-size: 2rem; font-weight: 700;">Santorin</h3>
                                <p style="font-size: 1rem; margin-bottom: 15px; color: #dfe6e9; line-height: 1.6;">Coucher de soleil magique sur la mer Égée.</p>
                                <a href="croisieres.php" style="display: inline-block; color: white; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); padding: 10px 20px; border-radius: 25px; text-decoration: none; font-weight: 600; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s;">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>

                        <!-- Card 5: Antarctica -->
                        <div class="carousel-card" data-index="4" style="position: absolute; width: 350px; height: 500px; background-image: url('https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?q=80&w=2674&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 25px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.5); cursor: pointer; transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);">
                            <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent 60%);"></div>
                            <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 30px;">
                                <span style="background: #fdcb6e; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Aventure</span>
                                <h3 style="margin: 15px 0 8px; font-size: 2rem; font-weight: 700;">Expédition Polaire</h3>
                                <p style="font-size: 1rem; margin-bottom: 15px; color: #dfe6e9; line-height: 1.6;">Voyage extraordinaire au bout du monde.</p>
                                <a href="croisieres.php" style="display: inline-block; color: white; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); padding: 10px 20px; border-radius: 25px; text-decoration: none; font-weight: 600; border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s;">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>

                    </div>
                    
                    <button class="carousel-nav-btn carousel-next" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); z-index: 100; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; font-size: 1.3rem; box-shadow: 0 8px 25px rgba(0,0,0,0.3); transition: all 0.3s ease;"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>

            <!-- News Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1400px; margin: 50px auto 0;">
                
                <!-- Article 1: Featured -->
                <div class="glass-card-item" style="grid-column: span 2; min-height: 400px; display: flex; flex-direction: column; justify-content: flex-end; position: relative; overflow: hidden; padding: 0;">
                    <div style="background-image: url('https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=2940&auto=format&fit=crop'); position: absolute; top:0; left:0; width:100%; height:100%; background-size: cover; background-position: center; transition: transform 0.5s;"></div>
                    <div style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); position: absolute; top:0; left:0; width:100%; height:100%;"></div>
                    
                    <div style="position: relative; z-index: 2; padding: 30px;">
                        <span style="background: #0984e3; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase;">À la une</span>
                        <h2 style="font-size: 2.5rem; margin: 15px 0 10px;">Les Merveilles de la Suisse</h2>
                        <p style="margin-bottom: 20px; max-width: 600px; line-height: 1.6;">Découvrez pourquoi les Alpes suisses sont la destination incontournable de 2026. Entre lacs cristallins et sommets enneigés, l'évasion est totale.</p>
                        <a href="#" class="glass-btn-action" style="display: inline-block; width: auto; padding: 10px 30px;">Lire l'article</a>
                    </div>
                </div>

                <!-- Article 2 -->
                <div class="glass-card-item" style="display: flex; flex-direction: column;">
                    <div style="height: 200px; background-image: url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=2940&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 15px; margin-bottom: 20px;"></div>
                    <div style="flex: 1;">
                        <span style="color: #f1c40f; font-size: 0.8rem; font-weight: 600;">GUIDE VOYAGE</span>
                        <h3 style="font-size: 1.4rem; margin: 10px 0;">Comment voyager léger ?</h3>
                        <p style="font-size: 0.9rem; color: #ddd; line-height: 1.5;">Nos 10 astuces pour ne prendre qu'un bagage cabine, même pour 3 semaines de road-trip.</p>
                    </div>
                    <a href="#" style="margin-top: 15px; color: #74b9ff; text-decoration: none; font-weight: 600;">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <!-- Article 3 -->
                <div class="glass-card-item" style="display: flex; flex-direction: column;">
                    <div style="height: 200px; background-image: url('https://images.unsplash.com/photo-1516483638261-f4dbaf036963?q=80&w=2786&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 15px; margin-bottom: 20px;"></div>
                    <div style="flex: 1;">
                        <span style="color: #2ecc71; font-size: 0.8rem; font-weight: 600;">ÉCO-TOURISME</span>
                        <h3 style="font-size: 1.4rem; margin: 10px 0;">Cinque Terre : Préserver l'héritage</h3>
                        <p style="font-size: 0.9rem; color: #ddd; line-height: 1.5;">Les nouvelles mesures pour protéger ce joyau italien du surtourisme tout en profitant de sa beauté.</p>
                    </div>
                    <a href="#" style="margin-top: 15px; color: #74b9ff; text-decoration: none; font-weight: 600;">En savoir plus <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <!-- Article 4 -->
                <div class="glass-card-item" style="display: flex; flex-direction: column;">
                    <div style="height: 200px; background-image: url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=2921&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 15px; margin-bottom: 20px;"></div>
                    <div style="flex: 1;">
                        <span style="color: #e74c3c; font-size: 0.8rem; font-weight: 600;">INSOLITE</span>
                        <h3 style="font-size: 1.4rem; margin: 10px 0;">Road Trip en Islande</h3>
                        <p style="font-size: 0.9rem; color: #ddd; line-height: 1.5;">Itinéraire conseillé pour 10 jours inoubliables sur la terre de glace et de feu.</p>
                    </div>
                    <a href="vols.php" style="margin-top: 15px; color: #74b9ff; text-decoration: none; font-weight: 600;">Découvrir <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <!-- Article 5: Japon -->
                <div class="glass-card-item" style="display: flex; flex-direction: column;">
                    <div style="height: 200px; background-image: url('https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?q=80&w=2000&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 15px; margin-bottom: 20px;"></div>
                    <div style="flex: 1;">
                        <span style="color: #ff9ff3; font-size: 0.8rem; font-weight: 600;">CULTURE</span>
                        <h3 style="font-size: 1.4rem; margin: 10px 0;">La magie des Sakuras</h3>
                        <p style="font-size: 0.9rem; color: #ddd; line-height: 1.5;">Le printemps à Kyoto est une période féérique. Préparez votre voyage pour admirer les cerisiers en fleurs.</p>
                    </div>
                    <a href="vols.php" style="margin-top: 15px; color: #74b9ff; text-decoration: none; font-weight: 600;">Explorer le Japon <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <!-- Article 6: NYC -->
                <div class="glass-card-item" style="display: flex; flex-direction: column;">
                    <div style="height: 200px; background-image: url('https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?q=80&w=2940&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 15px; margin-bottom: 20px;"></div>
                    <div style="flex: 1;">
                        <span style="color: #54a0ff; font-size: 0.8rem; font-weight: 600;">URBAIN</span>
                        <h3 style="font-size: 1.4rem; margin: 10px 0;">New York vue d'en haut</h3>
                        <p style="font-size: 0.9rem; color: #ddd; line-height: 1.5;">Notre sélection des meilleurs rooftops pour admirer la skyline de Manhattan au coucher du soleil.</p>
                    </div>
                    <a href="vols.php" style="margin-top: 15px; color: #74b9ff; text-decoration: none; font-weight: 600;">Voir New York <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <!-- Article 7: Bali -->
                <div class="glass-card-item" style="display: flex; flex-direction: column;">
                    <div style="height: 200px; background-image: url('https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=3840&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 15px; margin-bottom: 20px;"></div>
                    <div style="flex: 1;">
                        <span style="color: #00d2d3; font-size: 0.8rem; font-weight: 600;">DÉTENTE</span>
                        <h3 style="font-size: 1.4rem; margin: 10px 0;">Bali : L'île des Dieux</h3>
                        <p style="font-size: 0.9rem; color: #ddd; line-height: 1.5;">Entre rizières verdoyantes et plages de sable noir, découvrez pourquoi Bali reste indétrônable.</p>
                    </div>
                    <a href="vols.php" style="margin-top: 15px; color: #74b9ff; text-decoration: none; font-weight: 600;">S'évader à Bali <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <!-- Article 8: Rio -->
                <div class="glass-card-item" style="display: flex; flex-direction: column;">
                    <div style="height: 200px; background-image: url('https://images.unsplash.com/photo-1483729558449-99ef09a8c325?q=80&w=3840&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 15px; margin-bottom: 20px;"></div>
                    <div style="flex: 1;">
                        <span style="color: #ff6b6b; font-size: 0.8rem; font-weight: 600;">FESTIVITÉS</span>
                        <h3 style="font-size: 1.4rem; margin: 10px 0;">Le Rythme de Rio</h3>
                        <p style="font-size: 0.9rem; color: #ddd; line-height: 1.5;">Préparez-vous pour une expérience vibrante au cœur du Brésil. Copacabana vous attend.</p>
                    </div>
                    <a href="croisieres.php" style="margin-top: 15px; color: #74b9ff; text-decoration: none; font-weight: 600;">Danser à Rio <i class="fa-solid fa-arrow-right"></i></a>
                </div>


                <!-- Article 9: Marrakech -->
                <div class="glass-card-item" style="display: flex; flex-direction: column;">
                    <div style="height: 200px; background-image: url('https://images.unsplash.com/photo-1539020140153-e479b8c22e70?q=80&w=2000&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 15px; margin-bottom: 20px;"></div>
                    <div style="flex: 1;">
                        <span style="color: #e17055; font-size: 0.8rem; font-weight: 600;">CULTURE</span>
                        <h3 style="font-size: 1.4rem; margin: 10px 0;">Marrakech la Rouge</h3>
                        <p style="font-size: 0.9rem; color: #ddd; line-height: 1.5;">Perdez-vous dans les souks vibrants et découvrez la magie de la place Jemaa el-Fna.</p>
                    </div>
                    <a href="vols.php" style="margin-top: 15px; color: #74b9ff; text-decoration: none; font-weight: 600;">Explorer le Maroc <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <!-- Article 10: Rome -->
                <div class="glass-card-item" style="display: flex; flex-direction: column;">
                    <div style="height: 200px; background-image: url('https://images.unsplash.com/photo-1552832230-c0197dd311b5?q=80&w=2000&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 15px; margin-bottom: 20px;"></div>
                    <div style="flex: 1;">
                        <span style="color: #6c5ce7; font-size: 0.8rem; font-weight: 600;">HISTOIRE</span>
                        <h3 style="font-size: 1.4rem; margin: 10px 0;">Rome Éternelle</h3>
                        <p style="font-size: 0.9rem; color: #ddd; line-height: 1.5;">Le Colisée, le Vatican, la Dolce Vita. Une plongée au cœur de l'histoire.</p>
                    </div>
                    <a href="vols.php" style="margin-top: 15px; color: #74b9ff; text-decoration: none; font-weight: 600;">Visiter Rome <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <!-- Article 11: Sydney -->
                <div class="glass-card-item" style="display: flex; flex-direction: column;">
                    <div style="height: 200px; background-image: url('https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?q=80&w=2940&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 15px; margin-bottom: 20px;"></div>
                    <div style="flex: 1;">
                        <span style="color: #0fb9b1; font-size: 0.8rem; font-weight: 600;">OCEANIE</span>
                        <h3 style="font-size: 1.4rem; margin: 10px 0;">Vibrez à Sydney</h3>
                        <p style="font-size: 0.9rem; color: #ddd; line-height: 1.5;">De l'Opéra iconique aux plages de surfeurs de Bondi Beach.</p>
                    </div>
                    <a href="vols.php" style="margin-top: 15px; color: #74b9ff; text-decoration: none; font-weight: 600;">Partir en Australie <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <!-- Newsletter Widget -->
                <div class="glass-card-item" style="grid-column: 1 / -1; background: linear-gradient(135deg, rgba(9, 132, 227, 0.4), rgba(108, 92, 231, 0.4)); padding: 40px; text-align: center;">
                    <i class="fa-regular fa-paper-plane" style="font-size: 3rem; margin-bottom: 20px;"></i>
                    <h2 style="font-size: 2rem;">Rejoignez la communauté Earth Travel</h2>
                    <p style="margin: 10px 0 30px;">Recevez nos meilleures offres et actualités directement dans votre boîte mail.</p>
                    <div style="display: flex; gap: 10px; max-width: 500px; margin: 0 auto;">
                        <input type="email" placeholder="Votre adresse email" style="flex: 1; padding: 15px; border-radius: 10px; border: none; outline: none; background: rgba(255,255,255,0.9);">
                        <button class="glass-btn-action" style="border:none; cursor:pointer; background: #0984e3;">S'inscrire</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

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
                    // Hide sub-forms if open
                    const changeNameForm = document.getElementById('changeNameForm');
                    const changePassForm = document.getElementById('changePassForm');
                    const profileMainActions = document.getElementById('profileMainActions');
                    
                    if(changeNameForm) changeNameForm.style.display = 'none';
                    if(changePassForm) changePassForm.style.display = 'none';
                    if(profileMainActions) profileMainActions.style.display = 'block';
                });
            }
        });

        // Sub Forms Navigation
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

        // --- AJAX ACTIONS ---
        function updateProfile(action) {
            let formData = new FormData();
            formData.append('action', action);

            if (action === 'logout') {
                window.location.href = 'logout.php';
                return; // Stop execution here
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
                    window.location.reload(); // Refresh to see changes
                }
            });
        }
    </script>
</body>
    
    <!-- Profile Modal (Added at end of body) -->
    <?php if(isset($_SESSION['user'])): ?>
    <div class="modal-overlay" id="profileModal">
        <div class="profile-card">
            <button class="close-modal" id="closeProfile"><i class="fa-solid fa-xmark"></i></button>
            
            <div class="profile-header">
                <i class="fa-solid fa-circle-user"></i>
                <h3><?php echo htmlspecialchars($_SESSION['user']); ?></h3>
                <p style="font-size: 0.9rem; color:#777;"><?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?></p>
            </div>

            <!-- Main Actions -->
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

            <!-- Change Name Form -->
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

            <!-- Change Pass Form -->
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

    <!-- Chatbot Widget -->
    <?php include 'chatbot_widget.php'; ?>

<script src="js/responsive-nav.js" defer></script>
</body>
</html>

