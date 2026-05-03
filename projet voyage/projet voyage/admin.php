<?php
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Generate CSRF Token for securely deleting
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Logout Logic
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

require_once 'db_config.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Delete User Logic (CRUD)
    if (isset($_POST['delete_user_id']) && isset($_POST['csrf_token'])) {
        if (hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            $delete_id = (int) $_POST['delete_user_id'];
            
            try {
                $pdo->beginTransaction();
                
                // 1. Supprimer d'abord les réservations associées à cet utilisateur (Clé étrangère)
                $del_res = $pdo->prepare("DELETE FROM reservation WHERE id_utilisateur = ?");
                $del_res->execute([$delete_id]);
                
                // 2. Ensuite, on peut supprimer l'utilisateur en toute sécurité
                $del_stmt = $pdo->prepare("DELETE FROM utilisateur WHERE id_utilisateur = ?");
                $del_stmt->execute([$delete_id]);
                
                $pdo->commit();
                $success_msg = "L'utilisateur #$delete_id et ses réservations ont été supprimés avec succès.";
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error_msg = "Impossible de supprimer. Erreur de base de données : " . $e->getMessage();
            }
        } else {
            $error_msg = "Erreur de sécurité : Token CSRF invalide.";
        }
    }

    $stmt = $pdo->query("SELECT * FROM utilisateur ORDER BY date_inscription DESC");
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Earth Travel</title>
    
    <!-- Flygo Style -->
    <link rel="stylesheet" href="css/style_flygo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        /* -----------------------------------------------
           THEME SOMBRE (Comme vols.php et croisieres.php)
        ----------------------------------------------- */
        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #0a0e1a;
            color: white;
            overflow-x: hidden;
            margin: 0; padding: 0; box-sizing: border-box;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Bloque le JS white navbar par une priorité CSS */
        .navbar {
            background: rgba(10,14,26,0.5) !important;
            backdrop-filter: blur(15px) !important;
            box-shadow: 0 4px 30px rgba(0,0,0,0.5) !important;
            border-bottom: 1px solid rgba(255,255,255,0.05) !important;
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

        .booking-container {
            max-width: 1200px;
            margin: 0 auto 60px;
            padding: 0 20px;
        }

        .glass-panel {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 22px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 34px;
            margin-bottom: 24px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-family: inherit;
            color: white;
        }

        th, td {
            text-align: left;
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        th {
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.5);
            letter-spacing: 1px;
        }

        tr:last-child td {
            border-bottom: none;
        }
        
        tr:hover td {
            background-color: rgba(255,255,255,0.03);
            border-radius: 8px;
        }

        .hero-admin {
            padding: 130px 30px 44px;
            text-align: center;
            position: relative;
        }
        .hero-admin i {
            font-size: 2.5rem;
            color: #00a3ff;
            margin-bottom: 20px;
            filter: drop-shadow(0 0 15px rgba(0,163,255,0.4));
        }
        .hero-admin h1 {
            font-size: 3rem;
            font-weight: 900;
            letter-spacing: -1px;
            line-height: 1.08;
        }
        .hero-admin h1 span {
            background: linear-gradient(135deg, #00a3ff, #60d5ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-admin p {
            font-size: 1.08rem;
            color: rgba(255,255,255,0.5);
            font-weight: 400;
            margin-top: 12px;
        }
        .delete-btn {
            background: rgba(255,77,77,0.1);
            color: #ff4d4d;
            border: 1px solid rgba(255,77,77,0.3);
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .delete-btn:hover {
            background: #ff4d4d;
            color: white;
            box-shadow: 0 0 15px rgba(255,77,77,0.4);
        }
    </style>
</head>
<body>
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
        
        <nav class="nav-links" style="display: flex; gap: 20px; align-items: center;">
            <a href="index.php" style="color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem;">Accueil</a>
            <a href="news.php" style="color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem;">News</a>
            <a href="contact_view.php" style="color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem;">Contact</a>

            <a href="admin.php?logout=true" title="Déconnexion" style="color: white; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 35px; height: 35px; border-radius: 50%; background: rgba(255,77,77,0.1); transition: all 0.3s;" onmouseover="this.style.background='rgba(255,77,77,0.2)'" onmouseout="this.style.background='rgba(255,77,77,0.1)'">
                <i class="fa-solid fa-right-from-bracket" style="color: #ff4d4d; font-size: 1rem;"></i>
            </a>
        </nav>
    </header>

    <!-- Hero Header -->
    <header class="hero-admin">
        <i class="fa-solid fa-user-shield"></i>
        <h1>Espace <span>Admin</span></h1>
        <p>Gestion sécurisée des utilisateurs et des accès Earth Travel.</p>
    </header>

    <!-- Content -->
    <section class="booking-container">
        
        <?php if (!empty($success_msg)): ?>
            <div style="background: rgba(46, 204, 113, 0.15); border: 1px solid rgba(46, 204, 113, 0.3); color: #2ecc71; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success_msg); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
            <div style="background: rgba(231, 76, 60, 0.15); border: 1px solid rgba(231, 76, 60, 0.3); color: #e74c3c; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error_msg); ?>
            </div>
        <?php endif; ?>

        <div class="glass-panel">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                 <h2 style="font-size: 1.5rem; display: flex; align-items: center; gap: 10px;">
                     <i class="fa-solid fa-users" style="color: #00a3ff;"></i> Utilisateurs Inscrits
                 </h2>
                 <span style="background: rgba(0,163,255,0.1); border: 1px solid rgba(0,163,255,0.2); color: #00a3ff; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; font-weight: bold;"><?php echo count($clients); ?> clients</span>
            </div>
            
            <div class="table-container">
            
            <?php if (count($clients) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Date d'inscription</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($client['id_utilisateur']); ?></td>
                                <td style="font-weight: 600; color: var(--primary-blue);"><?php echo htmlspecialchars($client['nom']); ?></td>
                                <td><?php echo htmlspecialchars($client['email']); ?></td>
                                <td><?php echo htmlspecialchars($client['date_inscription']); ?></td>
                                <td style="text-align: right;">
                                    <form method="POST" action="admin.php" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.');" style="margin: 0;">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <input type="hidden" name="delete_user_id" value="<?php echo htmlspecialchars($client['id_utilisateur']); ?>">
                                        <button type="submit" class="delete-btn" title="Supprimer l'utilisateur">
                                            <i class="fa-solid fa-trash-can"></i> Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: rgba(255,255,255,0.4); padding: 40px; width: 100%;">
                    <i class="fa-solid fa-users-slash" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                    Aucun utilisateur trouvé.
                </p>
            <?php endif; ?>
        </div>
        </div>

    </section>

    <!-- Footer -->
    <footer style="text-align: center; padding: 30px 20px; background: rgba(10,14,26,0.8); backdrop-filter: blur(10px); border-top: 1px solid rgba(255,255,255,0.05); margin-top: auto;">
        <p style="color: rgba(255,255,255,0.4); font-size: 0.85rem; margin: 0;">&copy; 2025 Earth Voyage. Tous droits réservés.</p>
    </footer>

<?php include 'chatbot_widget.php'; ?>
</body>
</html>


