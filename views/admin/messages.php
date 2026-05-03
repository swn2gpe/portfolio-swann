<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Messages Contact</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #0a0a0a; color: white; font-family: 'Inter', sans-serif; }
        .admin-container { max-width: 1400px; margin: 0 auto; padding: 40px 20px; }
        .admin-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: rgba(255,255,255,0.05); padding: 30px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.1); }
        .stat-number { font-size: 3rem; font-weight: 700; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .filters { display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap; }
        .filter-btn { padding: 10px 20px; border-radius: 25px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; cursor: pointer; text-decoration: none; transition: 0.3s; }
        .filter-btn.active { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .messages-list { display: flex; flex-direction: column; gap: 20px; }
        .message-card { background: rgba(255,255,255,0.05); padding: 25px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.1); position: relative; }
        .message-card.non_lu { border-left: 4px solid #e74c3c; }
        .message-card.lu { border-left: 4px solid #f1c40f; }
        .message-card.traite { border-left: 4px solid #2ecc71; }
        .message-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; }
        .message-actions { display: flex; gap: 10px; }
        .btn-action { padding: 8px 15px; border-radius: 8px; background: rgba(255,255,255,0.1); color: white; text-decoration: none; font-size: 0.9rem; transition: 0.3s; border: none; cursor: pointer; }
        .btn-action:hover { background: rgba(255,255,255,0.2); }
        .btn-delete { background: rgba(231, 76, 60, 0.2); color: #e74c3c; }
        .btn-delete:hover { background: rgba(231, 76, 60, 0.3); }
        .interests { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 10px; }
        .interest-tag { padding: 4px 12px; border-radius: 15px; background: rgba(102, 126, 234, 0.2); color: #667eea; font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <h1><i class="fa-solid fa-envelope"></i> Messages de Contact</h1>
                <p style="color: #7f8c8d; margin-top: 5px; font-size: 0.9rem;">
                    <i class="fa-solid fa-user-shield"></i> Connecté en tant que <strong style="color: #667eea;"><?= htmlspecialchars($_SESSION['admin_username']) ?></strong> 
                    • Session active depuis <?= date('H:i', $_SESSION['admin_login_time']) ?>
                </p>
            </div>
            <div style="display:flex;gap:10px;align-items:center;">
                <a href="index.php" style="color: #667eea; text-decoration: none; padding: 10px 20px; border-radius: 10px; background: rgba(102, 126, 234, 0.1); border: 1px solid rgba(102, 126, 234, 0.3); transition: all 0.3s;" onmouseover="this.style.background='rgba(102, 126, 234, 0.2)'" onmouseout="this.style.background='rgba(102, 126, 234, 0.1)'">
                    <i class="fa-solid fa-arrow-left"></i> Portfolio
                </a>
                <a href="<?= url('admin', ['logout' => 1]) ?>" onclick="return confirm('Se déconnecter ?')" style="color: #e74c3c; text-decoration: none; padding: 10px 20px; border-radius: 10px; background: rgba(231, 76, 60, 0.1); border: 1px solid rgba(231, 76, 60, 0.3); transition: all 0.3s;" onmouseover="this.style.background='rgba(231, 76, 60, 0.2)'" onmouseout="this.style.background='rgba(231, 76, 60, 0.1)'">
                    <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                </a>
            </div>
        </div>

        <?php if (isset($_GET['msg'])): ?>
        <div style="background: rgba(46, 204, 113, 0.2); padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #2ecc71;">
            <i class="fa-solid fa-check-circle" style="color: #2ecc71;"></i> Action effectuée avec succès
        </div>
        <?php endif; ?>

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $stats['total'] ?></div>
                <div style="color: #bdc3c7; margin-top: 10px;">Total Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?= $stats['non_lu'] ?></div>
                <div style="color: #bdc3c7; margin-top: 10px;">Non Lus</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="background: linear-gradient(135deg, #f1c40f 0%, #f39c12 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?= $stats['lu'] ?></div>
                <div style="color: #bdc3c7; margin-top: 10px;">Lus</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?= $stats['traite'] ?></div>
                <div style="color: #bdc3c7; margin-top: 10px;">Traités</div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="filters">
            <a href="<?= url('admin', ['filter' => 'all']) ?>" class="filter-btn <?= $filter === 'all' ? 'active' : '' ?>">Tous (<?= $stats['total'] ?>)</a>
            <a href="<?= url('admin', ['filter' => 'non_lu']) ?>" class="filter-btn <?= $filter === 'non_lu' ? 'active' : '' ?>">Non lus (<?= $stats['non_lu'] ?>)</a>
            <a href="<?= url('admin', ['filter' => 'lu']) ?>" class="filter-btn <?= $filter === 'lu' ? 'active' : '' ?>">Lus (<?= $stats['lu'] ?>)</a>
            <a href="<?= url('admin', ['filter' => 'traite']) ?>" class="filter-btn <?= $filter === 'traite' ? 'active' : '' ?>">Traités (<?= $stats['traite'] ?>)</a>
        </div>

        <!-- Liste des messages -->
        <div class="messages-list">
            <?php if (!empty($messages)): ?>
                <?php foreach ($messages as $msg): ?>
                <div class="message-card <?= $msg['statut'] ?>">
                    <div class="message-header">
                        <div>
                            <h3 style="margin: 0 0 5px 0; font-size: 1.2rem;"><?= htmlspecialchars($msg['nom']) ?></h3>
                            <p style="color: #7f8c8d; margin: 0; font-size: 0.9rem;">
                                <i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($msg['email']) ?> • 
                                <i class="fa-solid fa-calendar"></i> <?= date('d/m/Y à H:i', strtotime($msg['date_envoi'])) ?>
                            </p>
                        </div>
                        <span style="padding: 4px 12px; border-radius: 15px; background: rgba(255,255,255,0.1); font-size: 0.85rem; text-transform: uppercase;">
                            <?= str_replace('_', ' ', $msg['statut']) ?>
                        </span>
                    </div>

                    <p style="color: #ecf0f1; line-height: 1.6; margin: 15px 0; white-space: pre-wrap;"><?= htmlspecialchars($msg['message']) ?></p>

                    <?php if (!empty($msg['interets'])): ?>
                    <div class="interests">
                        <?php 
                        $interets = json_decode($msg['interets'], true);
                        if (is_array($interets)) {
                            foreach ($interets as $interet) {
                                echo '<span class="interest-tag">' . htmlspecialchars($interet) . '</span>';
                            }
                        }
                        ?>
                    </div>
                    <?php endif; ?>

                    <div class="message-actions" style="margin-top: 20px;">
                        <a href="mailto:<?= htmlspecialchars($msg['email']) ?>" class="btn-action"><i class="fa-solid fa-reply"></i> Répondre</a>
                        <?php if ($msg['statut'] !== 'lu'): ?>
                        <a href="<?= url('admin', ['action' => 'mark_read', 'id' => $msg['id']]) ?>" class="btn-action"><i class="fa-solid fa-eye"></i> Marquer comme lu</a>
                        <?php endif; ?>
                        <?php if ($msg['statut'] !== 'traite'): ?>
                        <a href="<?= url('admin', ['action' => 'mark_treated', 'id' => $msg['id']]) ?>" class="btn-action"><i class="fa-solid fa-check"></i> Marquer comme traité</a>
                        <?php endif; ?>
                        <a href="<?= url('admin', ['action' => 'delete', 'id' => $msg['id']]) ?>" class="btn-action btn-delete" onclick="return confirm('Supprimer ce message ?')"><i class="fa-solid fa-trash"></i> Supprimer</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 60px; color: #7f8c8d;">
                    <i class="fa-solid fa-inbox" style="font-size: 4rem; margin-bottom: 20px; opacity: 0.5;"></i>
                    <p style="font-size: 1.2rem;">Aucun message dans cette catégorie</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
