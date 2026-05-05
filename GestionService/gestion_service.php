<?php

// Connexion à la base de données
$host = "localhost";
$user = "root";
$password = "";
$dbname = "gestionservice";

$configPath = __DIR__ . '/../config/database.php';
if (file_exists($configPath)) {
    $dbConfig = require $configPath;
    $host     = $dbConfig['host']     ?? $host;
    $user     = $dbConfig['username'] ?? $user;
    $password = $dbConfig['password'] ?? $password;
    $dbname   = $dbConfig['database'] ?? $dbname;
}

$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
    die('Erreur de connexion : ' . mysqli_connect_error());
}

//ACTIONS

// Ajouter un nouveau contact Personnel
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['modifier'])) {
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
    $adresse = mysqli_real_escape_string($conn, $_POST['adresse']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $telephone = mysqli_real_escape_string($conn, $_POST['num_mobile']);
    $date_recrutement = mysqli_real_escape_string($conn, $_POST['date_recrutement']);
    
    $sql = "INSERT INTO personnel (nom, prenom, adresse, email, num_mobile, date_recrutement) VALUES ('$nom', '$prenom', '$adresse', '$email', '$telephone', '$date_recrutement')";
    
    if (mysqli_query($conn, $sql)) {
        echo "Nouveau personnel ajouté avec succès.";
        header("Location: gestion_service.php");
        exit;
    } else {
        $erreur = "Erreur lors de l'ajout : " . mysqli_error($conn);
    }
}

// Modifier un personnel existant
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['modifier'])) {
    $numero_modifier = mysqli_real_escape_string($conn, $_GET['modifier']);
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
    $adresse = mysqli_real_escape_string($conn, $_POST['adresse']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $telephone = mysqli_real_escape_string($conn, $_POST['num_mobile']);
    $date_recrutement = mysqli_real_escape_string($conn, $_POST['date_recrutement']);
    
    $sql = "UPDATE personnel SET nom='$nom', prenom='$prenom', adresse='$adresse', num_mobile='$telephone', email='$email', date_recrutement='$date_recrutement' WHERE numero='$numero_modifier'";
    
    if (mysqli_query($conn, $sql)) {
        echo "Personnel modifié avec succès.";
        header("Location: gestion_service.php");
        exit;
    } else {
        $erreur = "Erreur lors de la modification : " . mysqli_error($conn);
    }
}

// Supprimer un personnel
if (isset($_GET['supprimer'])) {
    $numero_supprimer = mysqli_real_escape_string($conn, $_GET['supprimer']);
    $sql = "DELETE FROM personnel WHERE numero='$numero_supprimer'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: gestion_service.php");
        exit;
    } else {
        $erreur = "Erreur lors de la suppression : " . mysqli_error($conn);
    }
}

// Changer le statut (Activer/Désactiver)
if (isset($_GET['toggle_statut'])) {
    $numero_statut = mysqli_real_escape_string($conn, $_GET['toggle_statut']);
    
    // Récupérer le statut actuel
    $sql_check = "SELECT statut FROM personnel WHERE numero='$numero_statut'";
    $result_check = mysqli_query($conn, $sql_check);
    
    if ($row_check = mysqli_fetch_assoc($result_check)) {
        $new_statut = ($row_check['statut'] == 'actif') ? 'inactif' : 'actif';
        $sql_update = "UPDATE personnel SET statut='$new_statut' WHERE numero='$numero_statut'";
        
        if (mysqli_query($conn, $sql_update)) {
            header("Location: gestion_service.php");
            exit;
        } else {
            $erreur = "Erreur lors du changement de statut : " . mysqli_error($conn);
        }
    }
}

// RÉCUPÉRATION DES DONNÉES

// Récupérer un personnel pour modification
$contact_modifier = null;
if (isset($_GET['modifier'])) {
    $numero_modifier = mysqli_real_escape_string($conn, $_GET['modifier']);
    $sql = "SELECT * FROM personnel WHERE numero = '$numero_modifier'";
    $result_modifier = mysqli_query($conn, $sql);
    
    if ($result_modifier && mysqli_num_rows($result_modifier) > 0) {
        $contact_modifier = mysqli_fetch_assoc($result_modifier);
    }
}

// Récupérer tous les personnels
$sql = "SELECT numero, nom, prenom, adresse, num_mobile, email, date_recrutement, statut FROM personnel ORDER BY numero DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Erreur : " . mysqli_error($conn));
}

// Compter le nombre total de personnels
$sql_count = "SELECT COUNT(*) as total FROM personnel";
$result_count = mysqli_query($conn, $sql_count);
$total_personnel = mysqli_fetch_assoc($result_count)['total'];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion du Personnel - Dashboard Moderne</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header animate__animated animate__fadeInDown">
            <a href="../index.php?page=experience" class="back-btn" title="Retour à l'expérience">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="header-content">
                <div class="header-icon">
                    <i class="fas fa-users-cog"></i>
                </div>
                <h1>Gestion du <span class="gradient-text">Personnel</span></h1>
                <p class="header-subtitle">Système de gestion moderne et intuitif</p>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card primary animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 id="totalPersonnel"><?php echo $total_personnel; ?></h3>
                <p>Total Personnel</p>
            </div>
            
            <div class="stat-card success animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <h3 id="activePersonnel"><?php echo $total_personnel; ?></h3>
                <p>Personnel Actif</p>
            </div>
            
            <div class="stat-card warning animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                <div class="icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <h3><?php echo date('d/m/Y'); ?></h3>
                <p>Date d'aujourd'hui</p>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
            
            <!-- Form Section -->
            <div class="form-section">
                <h2>
                    <i class="fas fa-user-plus"></i>
                    <?php echo $contact_modifier ? 'Modifier le Personnel' : 'Ajouter un Nouveau Personnel'; ?>
                </h2>
                
                <?php if (isset($erreur)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $erreur; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo $contact_modifier ? '?modifier=' . $contact_modifier['numero'] : ''; ?>" id="personnelForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nom" class="form-label">
                                <i class="fas fa-user me-1"></i> Nom
                            </label>
                            <input type="text" class="form-control" id="nom" name="nom" 
                                   value="<?php echo $contact_modifier ? htmlspecialchars($contact_modifier['nom']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="prenom" class="form-label">
                                <i class="fas fa-user me-1"></i> Prénom
                            </label>
                            <input type="text" class="form-control" id="prenom" name="prenom" 
                                   value="<?php echo $contact_modifier ? htmlspecialchars($contact_modifier['prenom']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="col-md-12">
                            <label for="adresse" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i> Adresse
                            </label>
                            <input type="text" class="form-control" id="adresse" name="adresse" 
                                   value="<?php echo $contact_modifier ? htmlspecialchars($contact_modifier['adresse']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-1"></i> Email
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo $contact_modifier ? htmlspecialchars($contact_modifier['email']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="num_mobile" class="form-label">
                                <i class="fas fa-phone me-1"></i> Téléphone
                            </label>
                            <input type="tel" class="form-control" id="num_mobile" name="num_mobile" 
                                   value="<?php echo $contact_modifier ? htmlspecialchars($contact_modifier['num_mobile']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="col-md-12">
                            <label for="date_recrutement" class="form-label">
                                <i class="fas fa-calendar-alt me-1"></i> Date de Recrutement
                            </label>
                            <input type="date" class="form-control" id="date_recrutement" name="date_recrutement" 
                                   value="<?php echo $contact_modifier ? htmlspecialchars($contact_modifier['date_recrutement']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary-custom btn-custom">
                                <i class="fas fa-<?php echo $contact_modifier ? 'save' : 'plus'; ?> me-2"></i>
                                <?php echo $contact_modifier ? 'Enregistrer les modifications' : 'Ajouter le Personnel'; ?>
                            </button>
                            
                            <?php if ($contact_modifier): ?>
                                <a href="gestion_service.php" class="btn btn-custom" style="background: rgba(139, 92, 246, 0.2); color: #A78BFA; border: 1px solid rgba(139, 92, 246, 0.3);">
                                    <i class="fas fa-times me-2"></i>
                                    Annuler
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Table Section -->
            <div class="table-section">
                <!-- Header and Search Bar Container -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
                    <h2 class="mb-0">
                        <i class="fas fa-list-ul"></i>
                        Liste du Personnel
                    </h2>
                    
                    <!-- Search Bar -->
                    <div class="search-bar">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control" id="searchInput" placeholder="Rechercher par nom, prénom, email...">
                    </div>
                </div>

                <div class="table-container">
                    <?php if ($result->num_rows > 0): ?>
                        <table class="table" id="personnelTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Adresse</th>
                                    <th>Téléphone</th>
                                    <th>Email</th>
                                    <th>Date Recrutement</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr class="<?php echo (isset($row['statut']) && $row['statut'] == 'inactif') ? 'table-warning-custom' : ''; ?>">
                                        <td data-label="N°"><span class="badge-custom badge-primary">#<?php echo $row['numero']; ?></span></td>
                                        <td data-label="Nom"><strong><?php echo htmlspecialchars($row['nom']); ?></strong></td>
                                        <td data-label="Prénom"><?php echo htmlspecialchars($row['prenom']); ?></td>
                                        <td data-label="Adresse">
                                            <i class="fas fa-map-marker-alt text-muted me-1"></i>
                                            <?php echo htmlspecialchars($row['adresse']); ?>
                                        </td>
                                        <td data-label="Téléphone">
                                            <i class="fas fa-phone text-muted me-1"></i>
                                            <?php echo htmlspecialchars($row['num_mobile']); ?>
                                        </td>
                                        <td data-label="Email">
                                            <i class="fas fa-envelope text-muted me-1"></i>
                                            <?php echo htmlspecialchars($row['email']); ?>
                                        </td>
                                        <td data-label="Recrutement">
                                            <i class="fas fa-calendar text-muted me-1"></i>
                                            <?php echo date('d/m/Y', strtotime($row['date_recrutement'])); ?>
                                        </td>
                                        <td data-label="Actions">
                                            <a href="?modifier=<?php echo $row['numero']; ?>" class="action-btn btn-edit">
                                                <i class="fas fa-edit"></i> Modifier
                                            </a>
                                            <a href="?toggle_statut=<?php echo $row['numero']; ?>" 
                                               class="action-btn <?php echo (isset($row['statut']) && $row['statut'] == 'actif') ? 'btn-warning' : 'btn-success'; ?>"
                                               onclick="return confirm('Êtes-vous sûr de vouloir <?php echo (isset($row['statut']) && $row['statut'] == 'actif') ? 'désactiver' : 'activer'; ?> ce personnel ?');">
                                                <i class="fas fa-<?php echo (isset($row['statut']) && $row['statut'] == 'actif') ? 'ban' : 'check'; ?>"></i>
                                                <?php echo (isset($row['statut']) && $row['statut'] == 'actif') ? 'Désactiver' : 'Activer'; ?>
                                            </a>
                                            <a href="?supprimer=<?php echo $row['numero']; ?>" 
                                               class="action-btn btn-delete" 
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce personnel ?');">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-users-slash"></i>
                            <h4>Aucun personnel enregistré</h4>
                            <p>Commencez par ajouter votre premier membre du personnel ci-dessus.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#personnelTable tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });
        
        // Form validation with animation
        document.getElementById('personnelForm').addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enregistrement...';
            button.disabled = true;
        });
        
        // Auto-hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Add smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Update stats with animation
        function animateValue(element, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                element.innerHTML = Math.floor(progress * (end - start) + start);
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }
        
        // Animate counters on load
        window.addEventListener('load', function() {
            const totalPersonnel = <?php echo $total_personnel; ?>;
            const totalElement = document.getElementById('totalPersonnel');
            const activeElement = document.getElementById('activePersonnel');
            
            animateValue(totalElement, 0, totalPersonnel, 1000);
            animateValue(activeElement, 0, totalPersonnel, 1200);
        });
    </script>
<?php $conn->close(); ?>
</body>
</html>
