<?php
session_start();

require_once 'db_config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['password'])) {
        $nom = trim($_POST['name']);
        $email = trim($_POST['email']);
        // Sécurité E6 : Le hachage des mots de passe est OBLIGATOIRE
        $mot_de_passe = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Vérifie si l'utilisateur existe déjà
        $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "Un compte avec cet email existe déjà.";
        } else {
            // Créer le compte
            // Ajout de CURDATE() pour la date_inscription
            $stmt = $conn->prepare("INSERT INTO utilisateur (nom, email, mot_de_passe, date_inscription) VALUES (?, ?, ?, CURDATE())");
            $stmt->bind_param("sss", $nom, $email, $mot_de_passe);

            if ($stmt->execute()) {
                $_SESSION['email'] = $email;
                $_SESSION['nom'] = $nom;                $_SESSION['user'] = $nom; // Variable attendue par l'ensemble du projet                $message = "Inscription réussie ! Bienvenue, " . htmlspecialchars($nom) . ".";
                // Redirect after success
                header("Location: index.php");
                exit();
            } else {
                $message = "Erreur lors de l'inscription : " . $stmt->error;
            }
        }

        $stmt->close();
    } else {
        $message = "Tous les champs sont obligatoires !";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - EARTH TRAVEL</title>
    
    <!-- Flygo Style -->
    <link rel="stylesheet" href="css/style_flygo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

    <!-- Background -->
    <div class="bg-image" style="background-image: url('img/Bali.jpg');"></div>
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
                    <a href="login.php" style="color:white; text-decoration:none;"><i class="fa-solid fa-user"></i> Sign In</a>
                </div>
            </div>
        </header>

        <!-- Register Content -->
        <div style="flex:1; display:flex; align-items:center; justify-content:center; padding: 50px 0;">
            
            <div class="glass-card-item" style="padding: 50px; width: 100%; max-width: 450px; height: auto;">
                <div style="text-align: center; margin-bottom: 30px;">
                    <i class="fa-solid fa-user-plus" style="font-size: 3rem; color: rgba(255,255,255,0.8); margin-bottom: 20px;"></i>
                    <h2 style="font-size: 2rem; font-weight: 700;">Inscription</h2>
                    <p style="color: var(--text-gray);">Rejoignez l'aventure EARTH TRAVEL</p>
                </div>
                
                <?php if(!empty($message)): ?>
                    <div style="background: rgba(231, 76, 60, 0.4); padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center;">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form action="inscription.php" method="post" style="display: flex; flex-direction: column; gap: 20px;">
                    
                    <div class="form-group">
                        <label for="name" style="display: block; margin-bottom: 8px; color: #ddd; font-size:0.9rem;">Nom complet</label>
                        <div style="position:relative;">
                             <i class="fa-solid fa-user" style="position:absolute; left:15px; top:15px; color:rgba(255,255,255,0.5);"></i>
                             <input type="text" id="name" name="name" required placeholder="Votre nom"
                                style="width: 100%; padding: 12px 12px 12px 45px; border-radius: 50px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; outline: none;">
                        </div>
                    </div>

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
                        S'inscrire
                    </button>

                    <p style="text-align: center; margin-top: 20px; font-size: 0.9rem; color: #aaa;">
                        Déjà un compte ? <a href="login.php" style="color: white; font-weight: bold; text-decoration: underline;">Se connecter</a>
                    </p>
                </form>        
            </div>  
        </div>
    </div>
</body>
</html>

