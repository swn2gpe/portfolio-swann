<?php
session_start();

// Handle Login
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Demo credentials: admin / EarthAdmin2025
    if ($username === 'admin' && $password === 'EarthAdmin2025') {
        $_SESSION['is_admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - Earth Travel</title>
    
    <!-- Flygo Style -->
    <link rel="stylesheet" href="css/style_flygo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0a0e1a;
            color: white;
            overflow-x: hidden;
            margin: 0; padding: 0; box-sizing: border-box;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .bg-image {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=3840&auto=format&fit=crop');
            background-position: center; background-size: cover; z-index: -2;
            opacity: 0.4;
        }
        .bg-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(180deg, rgba(10,14,26,0.92) 0%, rgba(10,14,26,0.7) 40%, rgba(10,14,26,0.9) 100%);
            z-index: -1;
        }

        .login-card {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
        }
        
        .login-card label {
            color: rgba(255,255,255,0.7);
        }
        .login-card input {
            background: rgba(255,255,255,0.05);
            color: white;
            border: 1px solid rgba(255,255,255,0.2) !important;
            transition: all 0.3s;
        }
        .login-card input:focus {
            background: rgba(255,255,255,0.1);
            border-color: #00a3ff !important;
            outline: none;
            box-shadow: 0 0 10px rgba(0,163,255,0.3);
        }
        .btn-fancy {
            background: linear-gradient(135deg, #0057b7, #00a3ff) !important;
            color: white !important;
            border: none !important;
            font-weight: 700;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .btn-fancy:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,87,183,0.4);
        }
    </style>
</head>
<body>

    <!-- Background -->
    <div class="bg-image"></div>
    <div class="bg-overlay"></div>

    <!-- Header / Navbar -->
    <header class="navbar" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; background: rgba(10,14,26,0.3); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.05); position: sticky; top: 0; z-index: 100;">
        <div class="logo" style="display: flex; align-items: center; gap: 15px;">
            <a href="../../index.php?page=portfolio" title="Retour au Portfolio" style="color: white; text-decoration: none; display: flex; align-items: center; padding: 8px 15px; background: rgba(255,255,255,0.1); border-radius: 8px; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i>
                <span style="font-size: 0.9rem;">Portfolio</span>
            </a>
            <a href="index.php" style="text-decoration: none;">
                <span style="font-weight: 800; font-size: 1.8rem; color: white; letter-spacing: 1px;">EARTH TRAVEL</span>
            </a>
        </div>
        
        <nav class="nav-links" style="display: flex; gap: 20px;">
            <a href="index.php" style="color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem;">Accueil</a>
            <a href="news.php" style="color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem;">News</a>
            <a href="vols.php" style="color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem;">Vols</a>
            <a href="contact_view.php" style="color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem;">Contact</a>
        </nav>
    </header>

    <!-- Hero Header -->
    <header class="hero" style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding-top: 80px; padding-bottom: 20px;">
        <i class="fa-solid fa-lock" style="font-size: 3rem; margin-bottom: 20px; color: var(--secondary-yellow, #f1c40f);"></i>
        <h1 style="margin: 0; font-size: 2.5rem;">Accès Administrateur</h1>
        <p style="font-size: 1.1rem; margin-top: 10px; opacity: 0.9;">Veuillez vous identifier.</p>
    </header>

    <!-- Login Form -->
    <section class="login-section" style="padding: 40px 5% 100px; display: flex; justify-content: center; flex: 1; align-items: center;">
        <div class="login-card" style="padding: 40px; width: 100%; max-width: 400px; text-align: center;">
            
            <?php if ($error): ?>
                <div style="background: #ffe6e6; color: #d63031; padding: 10px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="admin_login.php" method="post" style="display: flex; flex-direction: column; gap: 20px;">
                <div class="form-group" style="text-align: left;">
                    <label for="username" style="display: block; margin-bottom: 8px; font-weight: 600;">Identifiant</label>
                    <input type="text" id="username" name="username" required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                </div>
                
                <div class="form-group" style="text-align: left;">
                    <label for="password" style="display: block; margin-bottom: 8px; font-weight: 600;">Mot de passe</label>
                    <input type="password" id="password" name="password" required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                </div>

                <button type="submit" class="btn-fancy" style="width: 100%; padding: 14px; margin-top: 10px; border-radius: 10px; cursor: pointer;">Se connecter</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer style="text-align: center; padding: 30px 20px; background: rgba(10,14,26,0.8); backdrop-filter: blur(10px); border-top: 1px solid rgba(255,255,255,0.05); margin-top: auto;">
        <p style="color: rgba(255,255,255,0.4); font-size: 0.85rem; margin: 0;">&copy; 2025 Earth Voyage. Tous droits réservés.</p>
    </footer>

<?php include 'chatbot_widget.php'; ?>
</body>
</html>


