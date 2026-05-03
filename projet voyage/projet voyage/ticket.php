<?php
session_start();
require_once 'db_config.php';

$id_res = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_res <= 0) {
    die("Ticket invalide.");
}

// Fetch details
$sql = "
SELECT 
    r.id_reservation, r.date_reservation, r.statut,
    v.date_depart, v.date_retour, v.prix,
    d.nom as ville, d.pays,
    u.nom as nom_client, u.email
FROM reservation r
JOIN voyage v ON r.id_voyage = v.id_voyage
JOIN destination d ON v.id_destination = d.id_destination
JOIN utilisateur u ON r.id_utilisateur = u.id_utilisateur
WHERE r.id_reservation = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_res);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Ticket introuvable.");
}

$ticket = $result->fetch_assoc();

// Format Data
$nomClient = htmlspecialchars($ticket['nom_client']);
$ville = htmlspecialchars($ticket['ville']);
$date = date('d M Y', strtotime($ticket['date_depart']));
$isCruise = stripos($ville, 'croisi') !== false || stripos($ville, 'ship') !== false || stripos($ticket['nom_client'], 'croisi') !== false;
$type = $isCruise ? 'CroisiÃ¨re' : 'Vol Aller-Retour';
$time = $isCruise ? '17:00' : '10:30'; // Dummy time
$gate = $isCruise ? 'Quai 5' : 'A' . ($ticket['id_reservation'] % 50 + 1);
$seat = ($ticket['id_reservation'] % 40 + 1) . "F";

// Codes
$depart = $isCruise ? 'PORT DE DÃ‰PART' : 'PARIS (CDG)';
$destination = strtoupper($ville);
$codeDepart = $isCruise ? 'PTD' : 'CDG';
$codeDest = substr($destination, 0, 3);
if(strpos($destination, '(') !== false) {
    if (preg_match('/\((.*?)\)/', $destination, $match) == 1) {
        $codeDest = $match[1];
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billet Ã‰lectronique #<?php echo $id_res; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style_flygo.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #0b1120;
            background-image:
                radial-gradient(ellipse at 20% 50%, rgba(59,130,246,0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(245,158,11,0.06) 0%, transparent 50%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            font-family: 'Space Grotesk', sans-serif;
        }

        .ticket-wrapper {
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.6s cubic-bezier(.22,.68,0,1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .ticket-card {
            background: linear-gradient(160deg, rgba(15,23,42,0.95) 0%, rgba(30,41,59,0.98) 100%);
            border-radius: 24px;
            overflow: hidden;
            box-shadow:
                0 30px 60px rgba(0,0,0,0.5),
                0 0 0 1px rgba(255,255,255,0.06),
                inset 0 1px 0 rgba(255,255,255,0.05);
            position: relative;
        }

        /* â”€â”€ Header â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .ticket-header {
            background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(15,23,42,0.98) 60%);
            padding: 28px 28px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .ticket-header .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 6px;
        }
        .ticket-header .brand i {
            color: #f59e0b;
            font-size: 1.3rem;
        }
        .ticket-header h2 {
            font-weight: 700;
            font-size: 1.2rem;
            background: linear-gradient(135deg, #f59e0b, #f97316);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 3px;
        }
        .ticket-header small {
            color: rgba(148,163,184,0.6);
            font-size: 0.72rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* â”€â”€ Body â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .ticket-body {
            padding: 28px;
        }

        /* Route */
        .route {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            position: relative;
        }
        .route-point { text-align: center; min-width: 70px; }
        .code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 2.4rem;
            font-weight: 700;
            color: #f1f5f9;
            letter-spacing: 3px;
            line-height: 1;
        }
        .city {
            font-size: 0.72rem;
            color: rgba(148,163,184,0.7);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 6px;
        }
        .route-middle {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            margin: 0 16px;
        }
        .route-middle::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0; right: 0;
            height: 1px;
            background: repeating-linear-gradient(90deg, rgba(255,255,255,0.12) 0px, rgba(255,255,255,0.12) 5px, transparent 5px, transparent 10px);
        }
        .plane-icon {
            position: relative;
            z-index: 2;
            background: rgba(15,23,42,0.95);
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #38bdf8;
            font-size: 1.2rem;
            transform: rotate(45deg);
            border: 1px solid rgba(56,189,248,0.2);
            box-shadow: 0 0 20px rgba(56,189,248,0.15);
        }

        /* Info grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 24px;
        }
        .info-item {
            background: rgba(255,255,255,0.03);
            border-radius: 10px;
            padding: 12px 14px;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .info-item label {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.62rem;
            color: rgba(148,163,184,0.5);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 6px;
            font-weight: 500;
        }
        .info-item label i { font-size: 0.65rem; }
        .info-item span {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            color: #e2e8f0;
            font-size: 1rem;
            display: block;
        }

        /* â”€â”€ Separator â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .ticket-separator {
            position: relative;
            height: 28px;
            margin: 0 -28px;
            overflow: visible;
        }
        .ticket-separator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 28px; right: 28px;
            height: 1px;
            border-top: 2px dashed rgba(255,255,255,0.08);
        }
        .ticket-separator::after {
            content: '';
        }
        .sep-left, .sep-right {
            position: absolute;
            width: 28px;
            height: 28px;
            background: #0b1120;
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
        }
        .sep-left { left: -14px; }
        .sep-right { right: -14px; }

        /* â”€â”€ QR Section â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .qr-section {
            text-align: center;
            padding: 20px 28px 8px;
        }
        .qr-frame {
            display: inline-block;
            position: relative;
            padding: 12px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        }
        .qr-frame::after {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 19px;
            background: linear-gradient(135deg, #f59e0b, #3b82f6);
            z-index: -1;
            opacity: 0.5;
        }
        .qr-frame img {
            width: 160px;
            height: 160px;
            display: block;
            border-radius: 6px;
        }
        .qr-hint {
            margin-top: 14px;
            color: rgba(148,163,184,0.5);
            font-size: 0.7rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .qr-hint span {
            display: block;
            font-family: 'JetBrains Mono', monospace;
            color: rgba(148,163,184,0.35);
            font-size: 0.65rem;
            margin-top: 4px;
            letter-spacing: 2px;
        }

        /* â”€â”€ Barcode decoration â”€â”€â”€â”€ */
        .barcode-deco {
            display: flex;
            gap: 2px;
            justify-content: center;
            padding: 16px 28px 10px;
            opacity: 0.2;
            height: 36px;
        }
        .barcode-deco span {
            display: block;
            width: 2px;
            height: 100%;
            background: white;
            border-radius: 1px;
        }

        /* â”€â”€ Footer â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .ticket-footer {
            background: linear-gradient(135deg, #f59e0b, #f97316);
            padding: 14px;
            text-align: center;
            font-weight: 700;
            color: #0f172a;
            font-size: 0.95rem;
            letter-spacing: 1px;
        }

        /* â”€â”€ Status pill â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 16px;
            letter-spacing: 0.5px;
        }
        .status-confirmed {
            background: rgba(34,197,94,0.12);
            color: #4ade80;
            border: 1px solid rgba(34,197,94,0.2);
        }
        .status-pending {
            background: rgba(245,158,11,0.12);
            color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.2);
        }
    </style>
</head>
<body>
    <div class="ticket-wrapper">
        <div class="ticket-card">
            <div class="ticket-header">
                <div class="brand">
                    <i class="fa-solid fa-earth-americas"></i>
                    <h2>EARTH TRAVEL</h2>
                </div>
                <small>Billet Ã‰lectronique</small>
            </div>

            <div class="ticket-body">
                <div class="route">
                    <div class="route-point">
                        <div class="code"><?php echo $codeDepart; ?></div>
                        <div class="city"><?php echo $depart; ?></div>
                    </div>
                    <div class="route-middle">
                        <div class="plane-icon">
                            <i class="fa-solid fa-plane"></i>
                        </div>
                    </div>
                    <div class="route-point">
                        <div class="code"><?php echo $codeDest; ?></div>
                        <div class="city"><?php echo $ville; ?></div>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <label><i class="fa-solid fa-user"></i> Passager</label>
                        <span><?php echo $nomClient; ?></span>
                    </div>
                    <div class="info-item">
                        <label><i class="fa-regular fa-calendar"></i> Date</label>
                        <span><?php echo $date; ?></span>
                    </div>
                    <div class="info-item">
                        <label><i class="fa-regular fa-clock"></i> Heure</label>
                        <span><?php echo $time; ?></span>
                    </div>
                    <div class="info-item">
                        <label><i class="fa-solid fa-door-open"></i> Porte</label>
                        <span><?php echo $gate; ?></span>
                    </div>
                    <?php if (!$isCruise): ?>
                    <div class="info-item">
                        <label><i class="fa-solid fa-chair"></i> SiÃ¨ge</label>
                        <span><?php echo $seat; ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="info-item">
                        <label><i class="fa-solid fa-star"></i> Classe</label>
                        <span>Eco</span>
                    </div>
                </div>

                <?php
                    $statut = isset($ticket['statut']) ? $ticket['statut'] : 'confirmÃ©e';
                    $isConfirmed = ($statut === 'confirmÃ©e' || $statut === 'confirmee');
                ?>
                <div style="text-align:center;">
                    <div class="status-pill <?php echo $isConfirmed ? 'status-confirmed' : 'status-pending'; ?>">
                        <i class="fa-solid fa-<?php echo $isConfirmed ? 'circle-check' : 'clock'; ?>"></i>
                        <?php echo $isConfirmed ? 'ConfirmÃ©' : ucfirst($statut); ?>
                    </div>
                </div>
            </div>

            <div class="ticket-separator">
                <div class="sep-left"></div>
                <div class="sep-right"></div>
            </div>

            <div class="qr-section">
                <?php
                $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
                $host = $_SERVER['HTTP_HOST'];
                $scriptDir = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
                $scriptDir = str_replace('\\', '/', $scriptDir);
                $ticketUrl = "$protocol://$host$scriptDir/ticket.php?id=$id_res";
                ?>
                <div class="qr-frame">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo urlencode($ticketUrl); ?>" alt="QR Code">
                </div>
                <p class="qr-hint">
                    Scannez pour vÃ©rifier
                    <span>RES #<?php echo $id_res; ?></span>
                </p>
            </div>

            <div class="barcode-deco">
                <?php for($b=0; $b<30; $b++): ?>
                    <span style="width:<?php echo rand(1,3); ?>px; height:<?php echo rand(60,100); ?>%;"></span>
                <?php endfor; ?>
            </div>

            <div class="ticket-footer">
                <i class="fa-solid fa-plane-departure" style="margin-right:8px;"></i>
                Bon Voyage !
            </div>
        </div>
    </div>
<?php include 'chatbot_widget.php'; ?>
<script src="js/responsive-nav.js" defer></script>
</body>
</html>
