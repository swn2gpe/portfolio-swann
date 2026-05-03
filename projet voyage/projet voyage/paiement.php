<?php
session_start();

// Vérification de la connexion de l'utilisateur
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['panier'])) {
    header("Location: news.php");
    exit;
}
$total = 0;
foreach ($_SESSION['panier'] as $item) {
    if(isset($item['prix'])) {
        $total += $item['prix'] * $item['quantite'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Sécurisé - Earth Travel</title>
    
    <!-- Flygo Style -->
    <link rel="stylesheet" href="css/style_flygo.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        .checkout-layout {
            display: flex;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            flex-wrap: wrap;
        }

        .checkout-col-left {
            flex: 1;
            min-width: 300px;
        }

        .checkout-col-right {
            flex: 1.5;
            min-width: 320px;
        }

        .glass-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            color: white;
            margin-bottom: 30px;
        }

        .glass-box h2 {
            margin-bottom: 25px;
            font-size: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding-bottom: 15px;
        }

        .order-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .item-info {
            display: flex;
            flex-direction: column;
        }

        .item-sub {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.6);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.9);
        }

        .glass-input {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
        }

        .glass-input:focus {
            background: rgba(255,255,255,0.2);
            border-color: #3498db;
        }

        .glass-input::placeholder {
            color: rgba(255,255,255,0.4);
        }

        .pay-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .pay-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
        }

        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <!-- Background -->
    <div class="bg-image" style="background-image: url('https://images.unsplash.com/photo-1525625293386-3f8f99389edd?q=80&w=3840&auto=format&fit=crop');"></div>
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
                <a href="panier.php" title="Retour Panier" style="color:white; text-decoration:none;">
                     <i class="fa-solid fa-arrow-left"></i> Retour Panier
                </a>
            </div>
        </header>

        <!-- Page Hero -->
        <div class="page-hero">
            <h1>Validation</h1>
            <p>Finalisez votre réservation en toute sécurité.</p>
        </div>

        <div class="checkout-layout">
            
            <!-- Left Col: Cart Summary -->
            <div class="checkout-col-left">
                <div class="glass-box">
                    <h2>Résumé de commande</h2>
                    <?php if (!empty($_SESSION['panier'])): ?>
                        <?php foreach ($_SESSION['panier'] as $item): ?>
                             <?php 
                                $prix = isset($item['prix']) ? $item['prix'] : 0;
                                $qt = isset($item['quantite']) ? $item['quantite'] : 1;
                                $type = isset($item['type']) ? $item['type'] : 'Voyage';
                             ?>
                            <div class="order-item">
                                <div class="item-info">
                                    <span style="font-weight:700; font-size:1.1rem;"><?php echo htmlspecialchars($item['nom']); ?></span>
                                    <span class="item-sub"><?php echo htmlspecialchars($type); ?> x<?php echo $qt; ?></span>
                                </div>
                                <div style="font-weight:700;">
                                    <?php echo number_format($prix * $qt, 2); ?> €
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <!-- PROMO CODE -->
                    <div style="margin-top:20px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 20px;">
                        <label style="font-weight:600; margin-bottom:8px; display:block;"><i class="fa-solid fa-tag"></i> Code Promo</label>
                        <div style="display:flex; gap:10px;">
                            <input type="text" id="promoCodeInput" class="glass-input" placeholder="Ex: BIENVENUE15" style="flex:1; text-transform:uppercase;">
                            <button type="button" id="applyPromoBtn" style="background:linear-gradient(45deg, #f59e0b, #e08e0b); color:white; border:none; padding:10px 20px; border-radius:12px; font-weight:700; cursor:pointer;"><i class="fa-solid fa-check"></i></button>
                        </div>
                        <div id="promoMessage" style="margin-top:10px; font-size:0.9rem;"></div>
                    </div>
                    
                    <div style="display:flex; justify-content:space-between; margin-top:20px; font-size:1.4rem; font-weight:800; color:#f1c40f;">
                        <span>Total à payer</span>
                        <span id="totalDisplay" data-original="<?php echo $total; ?>"><?php echo number_format($total, 2); ?> €</span>
                    </div>
                </div>

                <div class="glass-box" style="text-align:center;">
                    <i class="fa-solid fa-shield-halved" style="font-size:3rem; color:#2ecc71; margin-bottom:15px;"></i>
                    <h3>Paiement Sécurisé SSL</h3>
                    <p style="opacity:0.7; font-size:0.9rem; margin-top:10px;">
                        Toutes vos transactions sont chiffrées et sécurisées. Aucune donnée bancaire n'est stockée sur nos serveurs.
                    </p>
                </div>
            </div>

            <!-- Right Col: Payment Form -->
            <div class="checkout-col-right">
                <div class="glass-box">
                    <h2>Informations de Paiement</h2>
                    
                    <form id="payment-form">
                        <div class="form-group">
                            <label><i class="fa-solid fa-user"></i> Titulaire de la carte</label>
                            <input type="text" class="glass-input" placeholder="ex: Jean Dupont" required>
                        </div>

                        <div class="form-group">
                            <label><i class="fa-solid fa-credit-card"></i> Numéro de carte</label>
                            <div style="position:relative;">
                                <input type="text" class="glass-input" id="cc-input" placeholder="0000 0000 0000 0000" maxlength="19" required style="padding-right:40px;">
                                <i class="fa-brands fa-cc-visa" style="position:absolute; right:15px; top:12px; font-size:1.5rem; color:rgba(255,255,255,0.7);"></i>
                            </div>
                        </div>

                        <div style="display: flex; gap: 20px;">
                            <div class="form-group" style="flex:1;">
                                <label>Expiration</label>
                                <input type="text" class="glass-input" placeholder="MM/YY" maxlength="5" required>
                            </div>
                            <div class="form-group" style="flex:1;">
                                <label>CVC / CVV</label>
                                <div style="position:relative;">
                                    <input type="text" class="glass-input" placeholder="123" maxlength="3" required>
                                    <i class="fa-solid fa-circle-question" style="position:absolute; right:15px; top:12px; color:rgba(255,255,255,0.5);"></i>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="pay-btn" id="submit-button">
                            <i class="fa-solid fa-lock"></i> Payer <?php echo number_format($total, 2); ?> €
                            <span id="loader" style="display:none;"><i class="fa-solid fa-spinner fa-spin"></i></span>
                        </button>

                        <div class="secure-badge">
                            <i class="fa-brands fa-cc-visa"></i>
                            <i class="fa-brands fa-cc-mastercard"></i>
                            <i class="fa-brands fa-cc-amex"></i>
                            <i class="fa-brands fa-apple-pay"></i>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        <br><br>
    </div>

    <!-- Script de Simulation -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Formattage carte bancaire
        document.getElementById('cc-input').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            let formattedValue = '';
            for (let i = 0; i < value.length; i++) {
                if (i > 0 && i % 4 === 0) formattedValue += ' ';
                formattedValue += value[i];
            }
            e.target.value = formattedValue;
        });

        const form = document.getElementById('payment-form');
        const btn = document.getElementById('submit-button');
        const loader = document.getElementById('loader');
        
        // --- GESTION CODE PROMO ---
        const applyPromoBtn = document.getElementById('applyPromoBtn');
        const promoCodeInput = document.getElementById('promoCodeInput');
        const promoMessage = document.getElementById('promoMessage');
        const totalDisplay = document.getElementById('totalDisplay');
        const originalTotal = parseFloat(totalDisplay.getAttribute('data-original'));
        let activePromo = '';

        applyPromoBtn.addEventListener('click', () => {
            const code = promoCodeInput.value.trim().toUpperCase();
            if (code === 'BIENVENUE15') {
                activePromo = code;
                const newTotal = originalTotal * 0.85;
                totalDisplay.innerHTML = `<s style="font-size:1rem; opacity:0.6; margin-right:10px;">${originalTotal.toFixed(2)} €</s> <span style="color:#2ecc71;">${newTotal.toFixed(2)} €</span>`;
                btn.innerHTML = `<i class="fa-solid fa-lock"></i> Payer ${newTotal.toFixed(2)} € <span id="loader" style="display:none;"><i class="fa-solid fa-spinner fa-spin"></i></span>`;
                promoMessage.innerHTML = '<span style="color:#2ecc71;"><i class="fa-solid fa-check"></i> Code BIENVENUE15 appliqué ! (-15%)</span>';
            } else {
                activePromo = '';
                totalDisplay.innerHTML = `${originalTotal.toFixed(2)} €`;
                btn.innerHTML = `<i class="fa-solid fa-lock"></i> Payer ${originalTotal.toFixed(2)} € <span id="loader" style="display:none;"><i class="fa-solid fa-spinner fa-spin"></i></span>`;
                promoMessage.innerHTML = '<span style="color:#e74c3c;"><i class="fa-solid fa-xmark"></i> Code promo invalide.</span>';
            }
        });

        // --- SOUMISSION PAIEMENT ---
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Animation
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Traitement...';
            btn.style.opacity = "0.8";

            // Delai simulé
            await new Promise(r => setTimeout(r, 2000));

            Swal.fire({
                title: 'Paiement Accepté !',
                text: 'Redirection vers votre billet...',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                background: 'rgba(255, 255, 255, 0.95)'
            }).then(() => {
                let url = 'process_order.php';
                if (activePromo === 'BIENVENUE15') {
                    url += '?promo=' + activePromo;
                }
                window.location.href = url;
            });
        });
    </script>

<?php include 'chatbot_widget.php'; ?>
<script src="js/responsive-nav.js" defer></script>
</body>
</html>

