<?php
session_start();

// Redirect if no order just handled
if (!isset($_SESSION['last_order'])) {
    header("Location: index.php");
    exit;
}

$order = $_SESSION['last_order'];
$nomClient = isset($_SESSION['user']) ? $_SESSION['user'] : "Voyageur";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billet Confirmé - Earth Travel</title>
    
    <!-- Flygo Style -->
    <link rel="stylesheet" href="css/style_flygo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap');

        body {
            background-image: url('https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?q=80&w=3840&auto=format&fit=crop');
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Space Grotesk', 'Montserrat', sans-serif;
        }
        
        .confirmation-header {
            text-align: center;
            color: white;
            padding-top: 50px;
            text-shadow: 0 2px 20px rgba(0,0,0,0.6);
        }
        .confirmation-header h1 {
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .confirmation-header p {
            font-size: 1.05rem;
            opacity: 0.85;
        }

        /* Fix nav-links visibility */
        .nav-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.3s;
        }
        .nav-links a:hover, .nav-links a.active {
            color: #fff;
        }

        .tickets-scroll-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 50px;
            padding: 50px 20px 80px;
        }

        /* -- Boarding Pass --------------------------- */
        .boarding-pass {
            width: 880px;
            max-width: 95%;
            background: linear-gradient(145deg, rgba(15,23,42,0.92) 0%, rgba(30,41,59,0.95) 100%);
            border-radius: 24px;
            display: flex;
            box-shadow:
                0 25px 60px rgba(0,0,0,0.5),
                0 0 0 1px rgba(255,255,255,0.06),
                inset 0 1px 0 rgba(255,255,255,0.06);
            overflow: visible;
            position: relative;
            transform: translateY(30px);
            opacity: 0;
            animation: slideUp 0.7s cubic-bezier(.22,.68,0,1) forwards;
            backdrop-filter: blur(20px);
        }

        @keyframes slideUp {
            to { transform: translateY(0); opacity: 1; }
        }

        /* Perforated edge cutouts */
        .boarding-pass::before,
        .boarding-pass::after {
            content: '';
            position: absolute;
            width: 28px;
            height: 28px;
            background: transparent;
            border-radius: 50%;
            right: calc(30% - 14px);
            z-index: 5;
            box-shadow: 0 0 0 40px rgba(0,0,0,0.0); /* transparent punch */
        }
        .boarding-pass::before { top: -14px; background: rgba(0,0,0,0.35); backdrop-filter: blur(4px); }
        .boarding-pass::after  { bottom: -14px; background: rgba(0,0,0,0.35); backdrop-filter: blur(4px); }

        /* -- Main Section (left) ------------------ */
        .pass-main {
            flex: 2.5;
            padding: 32px 36px;
            position: relative;
            border-right: 2px dashed rgba(255,255,255,0.1);
        }

        .pass-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 16px;
            margin-bottom: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .airline-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .airline-logo img { height: 40px; }
        .airline-brand {
            font-weight: 700;
            font-size: 1.15rem;
            background: linear-gradient(135deg, #f59e0b, #f97316);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 2px;
        }
        .pass-type-badge {
            font-weight: 600;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 6px 14px;
            border-radius: 6px;
            background: rgba(245,158,11,0.12);
            color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.2);
        }

        /* Route / codes */
        .flight-route {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            position: relative;
        }
        .route-endpoint { text-align: center; min-width: 100px; }
        .route-endpoint:last-child { text-align: center; }

        .airport-code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 2.8rem;
            font-weight: 700;
            color: #f1f5f9;
            line-height: 1;
            letter-spacing: 3px;
        }

        .city-name {
            font-size: 0.78rem;
            color: rgba(148,163,184,0.8);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 6px;
        }

        .route-line {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            margin: 0 24px;
        }
        .route-line::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: repeating-linear-gradient(90deg, rgba(255,255,255,0.15) 0px, rgba(255,255,255,0.15) 6px, transparent 6px, transparent 12px);
        }
        .flight-icon {
            position: relative;
            z-index: 2;
            background: rgba(15,23,42,0.95);
            padding: 8px 14px;
            border-radius: 50%;
            color: #38bdf8;
            font-size: 1.4rem;
            transform: rotate(0deg);
            border: 1px solid rgba(56,189,248,0.2);
            box-shadow: 0 0 20px rgba(56,189,248,0.15);
        }
        .boarding-pass:not(.cruise-variant) .flight-icon {
            transform: rotate(45deg);
        }

        /* Details grid */
        .pass-details {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .detail-item {
            background: rgba(255,255,255,0.04);
            border-radius: 10px;
            padding: 12px 14px;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .detail-item label {
            display: block;
            font-size: 0.65rem;
            color: rgba(148,163,184,0.6);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 6px;
            font-weight: 500;
        }
        .detail-item span {
            font-family: 'JetBrains Mono', monospace;
            font-size: 1rem;
            font-weight: 700;
            color: #e2e8f0;
            white-space: nowrap;
        }

        /* -- Side Section (right) ---------------- */
        .pass-side {
            flex: 1;
            background: linear-gradient(160deg, rgba(245,158,11,0.15) 0%, rgba(15,23,42,0.98) 40%, rgba(15,23,42,0.98) 100%);
            padding: 32px 24px;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            position: relative;
            border-radius: 0 24px 24px 0;
        }
        .pass-side::before {
            content: '';
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 0;
            border-radius: 0 24px 24px 0;
            border: 1px solid rgba(255,255,255,0.04);
            pointer-events: none;
        }

        .pass-side-header {
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.72rem;
            color: rgba(148,163,184,0.7);
            font-weight: 500;
        }

        .boarding-time {
            font-family: 'JetBrains Mono', monospace;
            font-size: 2.6rem;
            font-weight: 700;
            color: #fbbf24;
            text-shadow: 0 0 30px rgba(245,158,11,0.25);
            margin: 4px 0;
        }

        .qr-code {
            background: white;
            padding: 12px;
            border-radius: 14px;
            margin: 16px auto;
            width: 110px;
            height: 110px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            position: relative;
        }
        .qr-code::after {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 17px;
            background: linear-gradient(135deg, #f59e0b, #3b82f6);
            z-index: -1;
            opacity: 0.6;
        }
        
        .qr-label {
            font-size: 0.68rem;
            color: rgba(148,163,184,0.5);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .pass-type-label {
            margin-top: auto;
            font-size: 0.72rem;
            opacity: 0.5;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Barcode decoration */
        .barcode-strip {
            margin-top: 20px;
            display: flex;
            gap: 2px;
            justify-content: center;
            opacity: 0.3;
            height: 30px;
        }
        .barcode-strip span {
            display: block;
            width: 2px;
            height: 100%;
            background: white;
            border-radius: 1px;
        }

        /* -- Home Button ------------------------- */
        .btn-home {
            background: linear-gradient(135deg, #f59e0b, #f97316);
            color: #0f172a;
            padding: 16px 44px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            box-shadow: 0 12px 30px rgba(245,158,11,0.25);
            transition: all 0.3s cubic-bezier(.22,.68,0,1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 40px rgba(245,158,11,0.35);
        }

        /* -- Responsive -------------------------- */
        @media (max-width: 800px) {
            .boarding-pass {
                flex-direction: column;
                border-radius: 20px;
            }
            .boarding-pass::before, .boarding-pass::after { display: none; }
            .pass-main {
                border-right: none;
                border-bottom: 2px dashed rgba(255,255,255,0.08);
                padding: 24px 20px;
            }
            .airport-code { font-size: 2rem; }
            .pass-details { grid-template-columns: repeat(2, 1fr); }
            .pass-side {
                padding: 20px;
                flex-direction: row;
                flex-wrap: wrap;
                gap: 16px;
                justify-content: center;
                border-radius: 0 0 20px 20px;
            }
            .pass-side::before { border-radius: 0 0 20px 20px; }
            .qr-code {
                width: 70px;
                height: 70px;
                margin: 0;
                padding: 8px;
            }
            .boarding-time { font-size: 2rem; }
            .barcode-strip { display: none; }
        }

        @media (max-width: 480px) {
            .pass-header { flex-direction: column; gap: 10px; align-items: flex-start; }
            .flight-route { margin-bottom: 20px; }
            .route-line { margin: 0 12px; }
            .airport-code { font-size: 1.6rem; }
        }
    </style>
</head>
<body>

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
        </header>

        <div class="confirmation-header">
            <i class="fa-solid fa-circle-check" style="font-size: 4rem; color: #2ecc71; margin-bottom: 20px;"></i>
            <h1 style="margin-bottom: 20px;">Bon Voyage, <?php echo htmlspecialchars($nomClient); ?>!</h1>
            <p>Votre commande #<?php echo $order['order_id']; ?> est confirmée.</p>
        </div>

        <div class="tickets-scroll-container">
            
            <?php foreach($order['items'] as $index => $item): ?>
                <?php 
                    $type = isset($item['type']) ? $item['type'] : 'Aller-Retour';
                    $isCruise = ($type === 'Croisière');
                    
                    // Use actual data if available, otherwise fallback
                    $depart = isset($item['ville_depart']) ? $item['ville_depart'] : "PARIS (CDG)";
                    $destination = strtoupper($item['nom']);
                    
                    // Use actual date if available
                    $date = isset($item['date_depart']) ? $item['date_depart'] : date('d M Y', strtotime('+'.(($index+1)*2).' weeks'));
                    
                    $time = "10:30";
                    $gate = "A" . rand(10, 55);
                    $seat = rand(1, 40) . chr(rand(65, 70)); // e.g., 12F
                ?>

                <div class="boarding-pass <?php echo $isCruise ? 'cruise-variant' : ''; ?>" style="animation-delay: <?php echo $index * 0.2; ?>s;">
                    <!-- LEFT SECTION -->
                    <div class="pass-main">
                        <div class="pass-header">
                            <div class="airline-logo">
                                <i class="fa-solid fa-earth-americas" style="color:#f59e0b; font-size:1.4rem;"></i>
                                <span class="airline-brand">EARTH TRAVEL</span>
                            </div>
                            <div class="pass-type-badge">
                                <?php echo $isCruise ? 'Billet de Croisière' : 'Carte d\'Embarquement'; ?>
                            </div>
                        </div>

                        <div class="flight-route">
                            <div class="route-endpoint">
                                <?php 
                                    $code = substr($depart, 0, 3);
                                    if(strpos($depart, '(') !== false) {
                                        if (preg_match('/\((.*?)\)/', $depart, $match) == 1) {
                                            $code = $match[1];
                                        }
                                    }
                                ?>
                                <div class="airport-code"><?php echo $code; ?></div>
                                <div class="city-name"><?php echo $depart; ?></div>
                            </div>
                            
                            <div class="route-line">
                                <i class="<?php echo $isCruise ? 'fa-solid fa-ship' : 'fa-solid fa-plane'; ?> flight-icon"></i>
                            </div>
                            
                            <div class="route-endpoint">
                                <?php 
                                    $destCode = substr($destination, 0, 3);
                                    if(strpos($destination, '(') !== false) {
                                        if (preg_match('/\((.*?)\)/', $destination, $match) == 1) {
                                            $destCode = $match[1];
                                        }
                                    }
                                ?>
                                <div class="airport-code"><?php echo $destCode; ?></div>
                                <div class="city-name"><?php echo $item['nom']; ?></div>
                            </div>
                        </div>

                        <div class="pass-details">
                            <div class="detail-item">
                                <label><i class="fa-solid fa-user" style="margin-right:4px;"></i> Passager</label>
                                <span><?php echo htmlspecialchars(strtoupper($nomClient)); ?></span>
                            </div>
                            <div class="detail-item">
                                <label><i class="fa-regular fa-calendar" style="margin-right:4px;"></i> Date</label>
                                <span><?php echo $date; ?></span>
                            </div>
                            <div class="detail-item">
                                <label><i class="fa-solid fa-<?php echo $isCruise ? 'anchor' : 'door-open'; ?>" style="margin-right:4px;"></i> <?php echo $isCruise ? 'Quai' : 'Porte'; ?></label>
                                <span><?php echo $gate; ?></span>
                            </div>
                            <?php if (!$isCruise): ?>
                            <div class="detail-item">
                                <label><i class="fa-solid fa-chair" style="margin-right:4px;"></i> Siège</label>
                                <span><?php echo $seat; ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- RIGHT SECTION -->
                    <div class="pass-side">
                        <div class="pass-side-header">
                            <?php echo $isCruise ? 'Départ' : 'Embarquement'; ?>
                        </div>
                        <div class="boarding-time">
                            <?php echo $time; ?>
                        </div>
                        
                        <div class="qr-code">
                            <?php 
                                $server = $_SERVER['HTTP_HOST'];
                                $path = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
                                $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
                                $path = str_replace('\\', '/', $path);
                                
                                if(isset($item['reservation_id'])) {
                                    $qrData = "$protocol://$server$path/ticket.php?id=" . $item['reservation_id'];
                                } else {
                                    $qrData = "Order-" . $order['order_id'] . "-Item-" . $index;
                                }
                            ?>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo urlencode($qrData); ?>" style="width:100%; height:100%;">
                        </div>
                        <div class="qr-label">Scanner le billet</div>

                        <div class="barcode-strip">
                            <?php for($b=0; $b<25; $b++): ?>
                                <span style="width:<?php echo rand(1,3); ?>px; height:<?php echo rand(60,100); ?>%;"></span>
                            <?php endfor; ?>
                        </div>

                        <div class="pass-type-label">
                            <?php echo $type; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <a href="index.php" class="btn-home">
                <i class="fa-solid fa-house"></i> Retour à l'accueil
            </a>

            <br><br>
        </div>
    </div>

<?php include 'chatbot_widget.php'; ?>
<script src="js/responsive-nav.js" defer></script>
</body>
</html>


