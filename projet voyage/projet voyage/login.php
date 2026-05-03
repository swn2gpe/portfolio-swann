<?php
session_start();
require_once 'db_config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!empty($_POST['email']) && !empty($_POST['password'])) {
        $email = trim($_POST['email']);
        $mot_de_passe = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Sécurité E6 : Vérification du hash (et non du clair)
            if (password_verify($mot_de_passe, $user['mot_de_passe'])) {
                $_SESSION['email'] = $user['email'];
                if(isset($user['nom'])) {
                    $_SESSION['nom'] = $user['nom'];
                    $_SESSION['user'] = $user['nom']; // Sync variable pour les pages classiques
                }
                
                header("Location: index.php");
                exit();
            } else {
                $message = "Email ou mot de passe incorrect.";
            }
        } else {
            $message = "Email ou mot de passe incorrect.";
        }
        $stmt->close();
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EARTH TRAVEL - Connexion</title>
    
    <!-- Flygo Style -->
    <link rel="stylesheet" href="css/style_flygo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

    <!-- Background -->
    <div class="bg-image" style="background-image: url('img/Santorin.jpg');"></div>
    <div class="bg-overlay"></div>

    <div class="main-container scroll-layout" style="display:flex; flex-direction:column;">
        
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
                    <a href="login.php" style="color:white; text-decoration:none; font-weight:700;"><i class="fa-solid fa-user"></i> Sign In</a>
                </div>
            </div>
        </header>

        <!-- Login Content -->
        <div style="flex:1; display:flex; align-items:center; justify-content:center; padding: 50px 0;">
            
            <div class="glass-card-item" style="padding: 50px; width: 100%; max-width: 450px; height: auto;">
                <div style="text-align: center; margin-bottom: 30px;">
                    <i class="fa-solid fa-user-circle" style="font-size: 4rem; color: rgba(255,255,255,0.8); margin-bottom: 20px;"></i>
                    <h2 style="font-size: 2rem; font-weight: 700;">Welcome Back</h2>
                    <p style="color: var(--text-gray);">Connectez-vous pour gérer votre compte</p>
                </div>
                
<?php if (!empty($message)): ?>
                      <div style="background: rgba(231, 76, 60, 0.2); border: 1px solid #e74c3c; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                          <?php echo htmlspecialchars($message); ?>
                      </div>
                  <?php endif; ?>

                  <form id="loginForm" action="" method="post" style="display: flex; flex-direction: column; gap: 20px;">
                    
                    <div class="form-group">
                        <label for="email" style="display: block; margin-bottom: 8px; color: #ddd; font-size:0.9rem;">Email</label>
                        <div style="position:relative;">
                            <i class="fa-solid fa-envelope" style="position:absolute; left:15px; top:15px; color:rgba(255,255,255,0.5);"></i>
                            <input type="email" id="email" name="email" required placeholder="Votre email"
                                style="width: 100%; padding: 12px 12px 12px 45px; border-radius: 50px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; outline: none;">
                        </div>
                    </div>
                
                    <div class="form-group">
                        <label for="password" style="display: block; margin-bottom: 8px; color: #ddd; font-size:0.9rem;">Mot de passe</label>
                         <div style="position:relative;">
                            <i class="fa-solid fa-lock" style="position:absolute; left:15px; top:15px; color:rgba(255,255,255,0.5);"></i>
                            <input type="password" id="password" name="password" required placeholder="••••••••"
                               style="width: 100%; padding: 12px 12px 12px 45px; border-radius: 50px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; outline: none;">
                        </div>
                    </div>
                
                    <button type="submit" class="glass-btn-action" style="padding: 15px; margin-top: 20px; border-radius: 50px; font-size: 1rem; cursor: pointer; background: var(--accent-blue); border:none;">
                        Se connecter
                    </button>

                    <p style="text-align: center; margin-top: 20px; font-size: 0.9rem; color: #aaa;">
                        Pas encore inscrit ? <a href="inscription.php" style="color: white; font-weight: bold; text-decoration: underline;">Créer un compte</a>
                    </p>
                </form>        
            </div>  
        </div>
    </div>
<?php include 'chatbot_widget.php'; ?>
<script src="js/responsive-nav.js" defer></script>
</body>
</html>

