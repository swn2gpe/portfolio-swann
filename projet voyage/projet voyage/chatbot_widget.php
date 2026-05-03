<!-- Hidden Admin Link for Presentation (Bottom Left Corner) -->
<a href="admin_login.php" style="position: fixed; bottom: 0; left: 0; width: 40px; height: 40px; z-index: 9999; cursor: default; opacity: 0;"></a>

<!-- Chatbot Eve - Modern Widget v2 -->
<link rel="stylesheet" href="css/chatbot.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Floating Toggler with Greeting Bubble -->
<div class="eve-launcher">
    <button class="chatbot-toggler" aria-label="Ouvrir le chat Eve">
        <span class="toggler-open">
            <div class="eve-avatar-btn">
                <i class="fa-solid fa-earth-americas"></i>
            </div>
            <span class="eve-badge"></span>
        </span>
        <span class="toggler-close"><i class="fa-solid fa-xmark"></i></span>
    </button>
    <div class="eve-greeting" id="eveGreeting">
        <p>Hey ! Besoin d'aide ? ðŸ’¬</p>
        <span class="eve-greeting-close" id="eveGreetingClose">&times;</span>
    </div>
</div>

<!-- Chat Window -->
<div class="chatbot">
    <header>
        <div class="header-info">
            <div class="eve-header-avatar">
                <i class="fa-solid fa-earth-americas"></i>
                <span class="online-indicator"></span>
            </div>
            <div class="header-text">
                <h2>Eve <span class="eve-ai-tag">IA</span></h2>
                <span class="status-text"><span class="status-dot"></span> Assistante voyage en ligne</span>
            </div>
        </div>
        <div class="header-actions">
            <span class="close-btn" title="Fermer"><i class="fa-solid fa-chevron-down"></i></span>
        </div>
    </header>
    <div class="quick-suggestions" id="quickSuggestions">
        <div class="suggestions-label"><i class="fa-solid fa-sparkles"></i> Suggestions rapides</div>
        <div class="suggestions-grid">
            <button data-msg="Quelles destinations proposez-vous ?"><i class="fa-solid fa-plane-departure"></i> Destinations</button>
            <button data-msg="Comment RÃ©server un voyage ?"><i class="fa-solid fa-calendar-check"></i> RÃ©server</button>
            <button data-msg="Quel est le climat des destinations ?"><i class="fa-solid fa-cloud-sun"></i> Climat</button>
            <button data-msg="Quelles ActivitÃ©s proposez-vous ?"><i class="fa-solid fa-person-hiking"></i> ActivitÃ©s</button>
        </div>
    </div>
    <ul class="chatbox">
        <li class="chat incoming">
            <div class="msg-avatar"><i class="fa-solid fa-earth-americas"></i></div>
            <div class="msg-content">
                <p>Bonjour ! ðŸ‘‹ Je suis <b>Eve</b>, votre assistante voyage.<br>Comment puis-je vous aider aujourd'hui ?</p>
                <div class="chat-time"><?php echo date('H:i'); ?></div>
            </div>
        </li>
    </ul>
    <div class="chat-input">
        <textarea placeholder="Tapez votre messageâ€¦" spellcheck="false" required></textarea>
        <span id="send-btn" title="Envoyer"><i class="fa-solid fa-paper-plane"></i></span>
    </div>
    <div class="chat-footer">
        PropulsÃ© par <b>Eve AI</b> Â· Earth Voyage
    </div>
</div>

<script src="js/chatbot.js" defer></script>
<script>
// Wait for loader to finish before showing chatbot
document.addEventListener('DOMContentLoaded', function() {
    const launcher = document.querySelector('.eve-launcher');
    const loader = document.getElementById('loader');
    
    if (!launcher) return;
    
    function showLauncher() {
        launcher.classList.add('visible');
    }
    
    // If no loader exists, show immediately
    if (!loader) {
        showLauncher();
        return;
    }
    
    // Watch for loader getting 'hidden' class
    const observer = new MutationObserver(function(mutations) {
        if (loader.classList.contains('hidden')) {
            setTimeout(showLauncher, 500);
            observer.disconnect();
        }
    });
    observer.observe(loader, { attributes: true, attributeFilter: ['class'] });
    
    // Fallback: show after 6s max
    setTimeout(showLauncher, 6000);

    // Auto greeting bubble
    const greeting = document.getElementById('eveGreeting');
    const greetingClose = document.getElementById('eveGreetingClose');
    if (!greeting) return;
    
    // Show after 3 seconds if chat not already open
    setTimeout(() => {
        if (!document.body.classList.contains('show-chatbot')) {
            greeting.classList.add('visible');
        }
    }, 3000);
    
    // Auto-hide after 8 seconds
    setTimeout(() => { greeting.classList.remove('visible'); }, 11000);
    
    // Manual close
    if (greetingClose) {
        greetingClose.addEventListener('click', (e) => {
            e.stopPropagation();
            greeting.classList.remove('visible');
        });
    }
});
</script>
