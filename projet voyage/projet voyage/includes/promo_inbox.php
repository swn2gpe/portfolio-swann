<?php
/**
 * Bandeau promotionnel événementiel + Boîte de réception navbar
 * Include ce fichier juste après la <header class="navbar"> dans chaque page.
 * Requiert : session démarrée, FontAwesome chargé.
 */

// ── Promotions événementielles ──────────────────────────
// ── Boîte de réception (notifications simulées) ─────────
$inboxMessages = [];

// Messages système
if (isset($_SESSION['user'])) {
    $inboxMessages[] = [
        'icon'  => 'fa-solid fa-gift',
        'color' => '#f59e0b',
        'title' => 'Cadeau de Bienvenue !',
        'text'  => 'Utilisez le code <strong>BIENVENUE15</strong> pour obtenir -15% sur votre réservation.',
        'time'  => 'Aujourd\'hui',
    ];
}

// Message de dernière réservation
if (isset($_SESSION['last_order'])) {
    $inboxMessages[] = [
        'icon'  => 'fa-solid fa-circle-check',
        'color' => '#22c55e',
        'title' => 'Réservation confirmée',
        'text'  => 'Commande #' . htmlspecialchars($_SESSION['last_order']['order_id']) . ' — consultez vos billets.',
        'time'  => 'Récent',
        'link'  => 'confirmation.php',
    ];
}

$inboxCount = count($inboxMessages);
?>

<!-- ═══════ STYLES ═══════ -->
<style>
/* ── Promo Banner ───────────────────────── */
.promo-banner-wrapper {
    position: relative;
    margin: 0 auto 0;
    max-width: 1200px;
    width: 95%;
    overflow: hidden;
    border-radius: 14px;
    z-index: 8;
}
.promo-banner-track {
    display: flex;
    transition: transform 0.5s cubic-bezier(.22,.68,0,1);
    width: 100%;
}
.promo-slide {
    min-width: 100%;
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 12px 24px;
    text-decoration: none;
    color: #e2e8f0;
    border: 1px solid;
    border-radius: 14px;
    backdrop-filter: blur(12px);
    transition: all 0.3s ease;
    flex-wrap: wrap;
}
.promo-slide:hover { transform: scale(1.005); filter: brightness(1.1); }
.promo-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    border: 1px solid;
    white-space: nowrap;
}
.promo-text {
    flex: 1;
    font-size: 0.88rem;
    line-height: 1.4;
}
.promo-cta {
    font-size: 0.8rem;
    font-weight: 600;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: gap 0.3s ease;
}
.promo-slide:hover .promo-cta { gap: 10px; }
.promo-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 8px;
}
.promo-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    border: none;
    background: rgba(255,255,255,0.2);
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 0;
}
.promo-dot.active { background: var(--dot-color, #f59e0b); transform: scale(1.3); }
.promo-close {
    position: absolute;
    top: 8px; right: 10px;
    background: rgba(0,0,0,0.3);
    border: none;
    color: rgba(255,255,255,0.5);
    width: 24px; height: 24px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 0.7rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    z-index: 2;
}
.promo-close:hover { background: rgba(0,0,0,0.5); color: white; }

/* ── Inbox (Navbar) ─────────────────────── */
.inbox-wrapper {
    position: relative;
}
.inbox-btn {
    background: none;
    border: none;
    color: white;
    cursor: pointer;
    font-size: 1.2rem;
    position: relative;
    padding: 6px;
    transition: color 0.3s;
}
.inbox-btn:hover { color: #f59e0b; }
.inbox-badge {
    position: absolute;
    top: 0; right: -2px;
    background: #ef4444;
    color: white;
    font-size: 0.6rem;
    font-weight: 700;
    min-width: 16px;
    height: 16px;
    line-height: 16px;
    text-align: center;
    border-radius: 10px;
    padding: 0 4px;
    pointer-events: none;
    animation: badgePulse 2s infinite;
}
@keyframes badgePulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.15); }
}
.inbox-dropdown {
    display: none;
    position: absolute;
    top: calc(100% + 12px);
    right: -10px;
    width: 340px;
    max-height: 420px;
    overflow-y: auto;
    background: linear-gradient(160deg, rgba(15,23,42,0.97), rgba(30,41,59,0.98));
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    backdrop-filter: blur(20px);
    z-index: 999;
    padding: 0;
}
.inbox-dropdown.open { display: block; animation: inboxIn 0.25s ease; }
@keyframes inboxIn {
    from { opacity: 0; transform: translateY(-8px); }
    to { opacity: 1; transform: translateY(0); }
}
.inbox-header {
    padding: 16px 18px 12px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.inbox-header h4 {
    margin: 0;
    color: #f1f5f9;
    font-size: 0.9rem;
    font-weight: 600;
}
.inbox-header span {
    font-size: 0.7rem;
    color: rgba(148,163,184,0.5);
}
.inbox-item {
    display: flex;
    gap: 12px;
    padding: 14px 18px;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    text-decoration: none;
    color: #e2e8f0;
    transition: background 0.2s;
    cursor: pointer;
}
.inbox-item:hover { background: rgba(255,255,255,0.04); }
.inbox-item-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    flex-shrink: 0;
}
.inbox-item-body { flex: 1; min-width: 0; }
.inbox-item-title {
    font-size: 0.82rem;
    font-weight: 600;
    margin-bottom: 3px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.inbox-item-title .time {
    font-size: 0.65rem;
    color: rgba(148,163,184,0.5);
    font-weight: 400;
}
.inbox-item-text {
    font-size: 0.75rem;
    color: rgba(148,163,184,0.7);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.inbox-empty {
    padding: 30px;
    text-align: center;
    color: rgba(148,163,184,0.5);
    font-size: 0.85rem;
}
.inbox-empty i { font-size: 2rem; margin-bottom: 10px; display: block; opacity: 0.3; }

/* Responsive */
@media (max-width: 768px) {
    .promo-slide { padding: 10px 16px; gap: 10px; }
    .promo-badge { font-size: 0.6rem; padding: 3px 8px; }
    .promo-text { font-size: 0.78rem; }
    .promo-cta { display: none; }
    .inbox-dropdown { width: 290px; right: -60px; }
}
</style>

<!-- ═══════ INBOX SCRIPT ═══════ -->
<script>
(function(){
    // Promo carousel
    var track = document.getElementById('promoTrack');
    if (track && track.children.length > 1) {
        var idx = 0, total = track.children.length;
        var dots = document.querySelectorAll('.promo-dot');
        function goTo(i) {
            idx = ((i % total) + total) % total;
            track.style.transform = 'translateX(-' + (idx * 100) + '%)';
            dots.forEach(function(d,j){ d.classList.toggle('active', j === idx); });
        }
        window.goToPromo = goTo;
        setInterval(function(){ goTo(idx + 1); }, 5000);
    }

    // Inbox — populate from PHP data
    var inboxData = <?php echo json_encode($inboxMessages, JSON_HEX_TAG | JSON_HEX_APOS); ?>;
    var list = document.getElementById('inboxList');
    var badge = document.getElementById('inboxBadge');
    var countLabel = document.getElementById('inboxCountLabel');
    var btn = document.getElementById('inboxBtn');
    var dd  = document.getElementById('inboxDropdown');

    if (list && badge) {
        if (inboxData.length === 0) {
            list.innerHTML = '<div class="inbox-empty"><i class="fa-solid fa-bell-slash"></i>Aucune notification</div>';
            badge.style.display = 'none';
        } else {
            badge.textContent = inboxData.length;
            if (countLabel) countLabel.textContent = inboxData.length + ' notification' + (inboxData.length > 1 ? 's' : '');
            var html = '';
            for (var i = 0; i < inboxData.length; i++) {
                var m = inboxData[i];
                var tag = m.link ? 'a' : 'div';
                var href = m.link ? ' href="' + m.link + '"' : '';
                html += '<' + tag + ' class="inbox-item"' + href + ' style="text-decoration:none;color:#e2e8f0;">';
                html += '<div class="inbox-item-icon" style="background:' + m.color + '20; color:' + m.color + ';"><i class="' + m.icon + '"></i></div>';
                html += '<div class="inbox-item-body">';
                html += '<div class="inbox-item-title">' + m.title + '<span class="time">' + m.time + '</span></div>';
                html += '<div class="inbox-item-text">' + m.text + '</div>';
                html += '</div>';
                html += '</' + tag + '>';
            }
            list.innerHTML = html;
        }
    }

    // Inbox toggle
    if (btn && dd) {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            dd.classList.toggle('open');
        });
        document.addEventListener('click', function(e) {
            if (!dd.contains(e.target) && e.target !== btn) {
                dd.classList.remove('open');
            }
        });
    }
})();
</script>

