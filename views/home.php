<!-- View: home.php — Section Hero + Teasers -->

<!-- 1. Hero Section -->
<section id="hero" class="hero-section">
    <div class="hero-content">
        <div class="hero-text">
            <h1>Je Suis <span class="gradient-text">Swann Phibel</span>,<br>Développeur Web </h1>
            <p class="hero-description">
                Étudiant en BTS SIO. Je code, je crée, je casse les murs du web.
            </p>
            <div class="hero-cta">
                <a href="<?= url('portfolio') ?>" class="btn btn-primary">Mes Créations <i class="fa-solid fa-spray-can"></i></a>
                <a href="<?= url('about') ?>" class="btn btn-outline">Qui suis-je ? <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="social-links">
                <a href="https://www.linkedin.com/in/swann-phibel-9a93b8340/" target="_blank" aria-label="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
                <a href="https://github.com/swn2gpe" target="_blank" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="image-wrapper">
                <div class="hero-image-placeholder">
                    <div class="code-terminal">
                        <div class="terminal-header">
                            <span class="terminal-dot dot-red"></span>
                            <span class="terminal-dot dot-yellow"></span>
                            <span class="terminal-dot dot-green"></span>
                            <span class="terminal-title">swann.js</span>
                        </div>
                        <div class="terminal-body">
                            <div class="code-line"><span class="code-comment">// Portfolio — 2025</span></div>
                            <div class="code-line">&nbsp;</div>
                            <div class="code-line"><span class="code-keyword">const</span> <span class="code-var">dev</span> = {</div>
                            <div class="code-line">&nbsp;&nbsp;<span class="code-prop">nom</span>: <span class="code-string">"Swann Phibel"</span>,</div>
                            <div class="code-line">&nbsp;&nbsp;<span class="code-prop">role</span>: <span class="code-string">"Dev Web"</span>,</div>
                            <div class="code-line">&nbsp;&nbsp;<span class="code-prop">stack</span>: [</div>
                            <div class="code-line">&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-string">"PHP"</span>, <span class="code-string">"JavaScript"</span>,</div>
                            <div class="code-line">&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-string">"CSS"</span>, <span class="code-string">"MySQL"</span>,</div>
                            <div class="code-line">&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-string">"Python"</span>, <span class="code-string">"C#"</span></div>
                            <div class="code-line">&nbsp;&nbsp;],</div>
                            <div class="code-line">&nbsp;&nbsp;<span class="code-prop">dispo</span>: <span class="code-keyword">true</span>,</div>
                            <div class="code-line">};</div>
                            <div class="code-line">&nbsp;</div>
                            <div class="code-line"><span class="code-var">dev</span>.<span class="code-fn">build</span>(); <span class="code-comment">// 🚀</span></div>
                            <div class="code-line"><span class="code-cursor">▊</span></div>
                        </div>
                    </div>
                </div>
                <div class="circle-decoration"></div>
                <div class="floating-card c1">
                    <i class="fa-solid fa-bolt"></i> <span>Rapide</span>
                </div>
                <div class="floating-card c2">
                    <i class="fa-solid fa-pen-nib"></i> <span>Créatif</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bande Dégradée -->
<div class="scrolling-band">
    <div class="band-content">
        <span>✦ C#</span><span>✦ PYTHON</span><span>✦ SQL</span><span>✦ OFFICE 365</span>
        <span>✦ IA</span><span>✦ HTML5</span><span>✦ CSS3</span><span>✦ JAVASCRIPT</span>
        <span>✦ PHP</span><span>✦ UI/UX DESIGN</span><span>✦ NETWORK</span><span>✦ VISUAL STUDIO</span>
        <span>✦ MYSQL</span><span>✦ CREATIVE</span><span>✦ RESPONSIVE</span><span>✦ GIT</span>
        <span>✦ C#</span><span>✦ PYTHON</span><span>✦ SQL</span>
    </div>
</div>

<!-- Teaser Services -->
<section id="services" class="section-padding teaser-section">
    <div class="teaser-block">
        <div class="graffiti-label"><i class="fa-solid fa-spray-can"></i> SERVICES</div>
        <h2 class="teaser-heading">Ce que je <span class="gradient-text">propose</span></h2>
        <div class="teaser-icons-row">
            <div class="teaser-icon-item"><i class="fa-solid fa-layer-group"></i><span>UI / UX</span></div>
            <div class="teaser-icon-item"><i class="fa-solid fa-palette"></i><span>Design</span></div>
            <div class="teaser-icon-item"><i class="fa-solid fa-code"></i><span>Dev Web</span></div>
        </div>
        <a href="<?= url('portfolio') ?>" class="btn btn-primary">Découvrir <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<!-- Teaser Parcours -->
<section id="experience" class="section-padding teaser-section">
    <div class="teaser-block">
        <div class="graffiti-label"><i class="fa-solid fa-road"></i> PARCOURS</div>
        <h2 class="teaser-heading">Mon <span class="gradient-text">Histoire</span></h2>
        <p class="teaser-desc">Du Brevet au BTS SIO — chaque étape a forgé ma vision du numérique.</p>
        <div class="teaser-timeline-mini">
            <div class="mini-step"><span class="mini-year">2018</span><span class="mini-line"></span><span class="mini-label">Brevet</span></div>
            <div class="mini-step"><span class="mini-year">2021</span><span class="mini-line"></span><span class="mini-label">Bac</span></div>
            <div class="mini-step active"><span class="mini-year">2024</span><span class="mini-line"></span><span class="mini-label">BTS SIO</span></div>
        </div>
        <a href="<?= url('experience') ?>" class="btn btn-primary">Voir le parcours <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<!-- Teaser Portfolio -->
<section id="work" class="section-padding teaser-section">
    <div class="teaser-block">
        <div class="graffiti-label"><i class="fa-solid fa-fire"></i> PORTFOLIO</div>
        <h2 class="teaser-heading">Dernières <span class="gradient-text">Créations</span></h2>
        <div class="teaser-projects-preview">
            <!-- Portfolio Thumb -->
            <div class="preview-thumb">
                <div class="thumb-mockup" style="background: #0d0d0d;">
                    <div class="mini-bar"><span style="color:#FF0055; font-weight:700; font-size:0.5rem;">SP</span><div style="display:flex; gap:6px;"><span style="font-size:0.35rem; color:rgba(255,255,255,0.4);">Accueil</span><span style="font-size:0.35rem; color:#FF0055;">Portfolio</span></div></div>
                    <div style="padding:6px;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:4px;">
                            <div style="background:#1a1a1a; border-radius:4px; padding:5px;"><div style="background:linear-gradient(135deg,#FF0055,#ff3377); height:20px; border-radius:3px; margin-bottom:3px;"></div><div style="height:3px; background:#333; border-radius:2px; width:70%;"></div></div>
                            <div style="background:#1a1a1a; border-radius:4px; padding:5px;"><div style="background:linear-gradient(135deg,#0066cc,#1a75ff); height:20px; border-radius:3px; margin-bottom:3px;"></div><div style="height:3px; background:#333; border-radius:2px; width:55%;"></div></div>
                        </div>
                    </div>
                </div>
                <span class="thumb-label">Portfolio</span>
            </div>
            <!-- Earth Travel Thumb -->
            <div class="preview-thumb">
                <div class="thumb-mockup" style="background: linear-gradient(180deg, #0a1628, #0d2137);">
                    <div class="mini-bar"><span style="font-size:0.4rem; color:#f39c12; font-weight:700;">🌍 EARTH</span><div style="display:flex; gap:4px;"><span style="font-size:0.3rem; color:rgba(255,255,255,0.4);">News</span><span style="font-size:0.3rem; color:#f39c12;">Vols</span></div></div>
                    <div style="padding:5px;">
                        <div style="background:linear-gradient(135deg,rgba(9,132,227,0.3),rgba(26,117,255,0.15)); border:1px solid rgba(26,117,255,0.2); border-radius:5px; padding:6px; text-align:center; margin-bottom:5px;">
                            <div style="font-size:0.7rem;">✈️</div>
                            <div style="font-size:0.35rem; font-weight:600; color:white;">Découvrez le monde</div>
                        </div>
                        <div style="display:flex; gap:3px;">
                            <div style="flex:1; height:25px; background:url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=200&h=100&fit=crop') center/cover; border-radius:3px;"></div>
                            <div style="flex:1; height:25px; background:url('https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=200&h=100&fit=crop') center/cover; border-radius:3px;"></div>
                        </div>
                    </div>
                </div>
                <span class="thumb-label">Earth Travel</span>
            </div>
            <!-- Gestion Thumb -->
            <div class="preview-thumb">
                <div class="thumb-mockup" style="background: #f8f9fa; display:flex;">
                    <div style="width:20px; background:white; border-right:1px solid #e8e8e8; display:flex; flex-direction:column; align-items:center; padding:6px 0; gap:3px;">
                        <div style="width:10px; height:10px; background:linear-gradient(135deg,#ff5e62,#ff9966); border-radius:3px;"></div>
                        <div style="width:12px; height:12px; border-radius:3px; background:linear-gradient(135deg,#ff5e62,#ff9966); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-house" style="font-size:0.25rem; color:white;"></i></div>
                        <div style="width:12px; height:12px; border-radius:3px;"><i class="fa-solid fa-users" style="font-size:0.25rem; color:#aaa;"></i></div>
                    </div>
                    <div style="flex:1; padding:6px 8px; overflow:hidden;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:5px;">
                            <span style="font-size:0.4rem; font-weight:700; color:#333;">Employés</span>
                            <span style="font-size:0.25rem; background:linear-gradient(135deg,#ff5e62,#ff9966); color:white; padding:2px 4px; border-radius:2px;">+ Ajouter</span>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:3px; margin-bottom:5px;">
                            <div style="background:white; border-radius:3px; padding:3px; text-align:center; box-shadow:0 1px 3px rgba(0,0,0,0.08);"><div style="font-size:0.5rem; font-weight:700; color:#ff5e62;">24</div><div style="font-size:0.2rem; color:#999;">Employés</div></div>
                            <div style="background:white; border-radius:3px; padding:3px; text-align:center; box-shadow:0 1px 3px rgba(0,0,0,0.08);"><div style="font-size:0.5rem; font-weight:700; color:#4CAF50;">5</div><div style="font-size:0.2rem; color:#999;">Services</div></div>
                            <div style="background:white; border-radius:3px; padding:3px; text-align:center; box-shadow:0 1px 3px rgba(0,0,0,0.08);"><div style="font-size:0.5rem; font-weight:700; color:#2196F3;">3</div><div style="font-size:0.2rem; color:#999;">En congé</div></div>
                        </div>
                        <div style="background:white; border-radius:3px; padding:3px; box-shadow:0 1px 3px rgba(0,0,0,0.08);">
                            <div style="display:flex; gap:5px; padding:2px 0; border-bottom:1px solid #f0f0f0; font-size:0.25rem; color:#999; font-weight:600;"><span style="flex:1;">Nom</span><span style="flex:1;">Service</span><span style="flex:1;">Statut</span></div>
                            <div style="display:flex; gap:5px; padding:2px 0; font-size:0.25rem; color:#555;"><span style="flex:1;">Dupont J.</span><span style="flex:1;">IT</span><span style="flex:1; color:#4CAF50; font-weight:600;">Actif</span></div>
                        </div>
                    </div>
                </div>
                <span class="thumb-label">Gestion</span>
            </div>
            <!-- Mindforge Thumb -->
            <div class="preview-thumb">
                <div class="thumb-mockup" style="background: linear-gradient(180deg, #0f0c29, #1a1040);">
                    <div class="mini-bar"><span style="font-size:0.4rem; color:#a78bfa; font-weight:700;">⚡ MINDFORGE</span></div>
                    <div style="padding:5px;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:3px; margin-bottom:4px;">
                            <div style="background:rgba(167,139,250,0.15); border:1px solid rgba(167,139,250,0.2); border-radius:4px; padding:4px; text-align:center;"><div style="font-size:0.6rem;">🧠</div><div style="font-size:0.25rem; color:#a78bfa;">Flashcards</div></div>
                            <div style="background:rgba(99,102,241,0.15); border:1px solid rgba(99,102,241,0.2); border-radius:4px; padding:4px; text-align:center;"><div style="font-size:0.6rem;">🗺️</div><div style="font-size:0.25rem; color:#818cf8;">MindMaps</div></div>
                        </div>
                        <div style="background:rgba(255,255,255,0.04); border-radius:4px; padding:4px 5px;">
                            <div style="height:3px; background:rgba(255,255,255,0.08); border-radius:2px; overflow:hidden;"><div style="height:100%; width:74%; background:linear-gradient(90deg,#a78bfa,#6366f1);"></div></div>
                            <div style="font-size:0.25rem; color:#a78bfa; text-align:right; margin-top:2px;">74%</div>
                        </div>
                    </div>
                </div>
                <span class="thumb-label">Mindforge</span>
            </div>
            <!-- Tropikwaffle Thumb -->
            <div class="preview-thumb">
                <div class="thumb-mockup" style="background: linear-gradient(180deg, #1a0a00, #2d1200);">
                    <div class="mini-bar"><span style="font-size:0.4rem; color:#fb923c; font-weight:700;">🧇 TROPIKWAFFLE</span></div>
                    <div style="padding:5px;">
                        <div style="background:linear-gradient(135deg,rgba(251,146,60,0.2),rgba(251,191,36,0.1)); border:1px solid rgba(251,146,60,0.2); border-radius:5px; padding:5px; text-align:center; margin-bottom:4px;">
                            <div style="font-size:0.7rem;">🧇🌴</div>
                            <div style="font-size:0.3rem; font-weight:700; color:#fb923c;">Waffles tropicaux</div>
                        </div>
                        <div style="display:flex; flex-direction:column; gap:2px;">
                            <div style="background:rgba(255,255,255,0.04); border-radius:3px; padding:3px 5px; display:flex; justify-content:space-between; border:1px solid rgba(251,146,60,0.1);"><span style="font-size:0.25rem; color:rgba(255,255,255,0.6);">🌺 Mangue</span><span style="font-size:0.25rem; color:#fb923c;">4.50€</span></div>
                            <div style="background:rgba(255,255,255,0.04); border-radius:3px; padding:3px 5px; display:flex; justify-content:space-between; border:1px solid rgba(251,146,60,0.1);"><span style="font-size:0.25rem; color:rgba(255,255,255,0.6);">🥥 Coco</span><span style="font-size:0.25rem; color:#fb923c;">4.00€</span></div>
                        </div>
                    </div>
                </div>
                <span class="thumb-label">Tropikwaffle</span>
            </div>
            <!-- Ti Kalandriyé Thumb -->
            <div class="preview-thumb">
                <div class="thumb-mockup" style="background: #f2f2f7;">
                    <div class="mini-bar" style="background:#fff; border-bottom:1px solid #e5e5ea;"><span style="font-size:0.4rem; color:#6366f1; font-weight:700;">📅 Kalandriyé</span><div style="display:flex; gap:4px;"><span style="font-size:0.3rem; color:#8e8e93;">KR</span><span style="font-size:0.3rem; color:#6366f1;">FR</span></div></div>
                    <div style="padding:5px 6px;">
                        <div style="background:#fff; border-radius:5px; padding:5px; margin-bottom:4px; box-shadow:0 1px 2px rgba(0,0,0,0.05);">
                            <div style="font-size:0.35rem; font-weight:700; color:#1c1c1e; text-align:center; margin-bottom:3px;">Févryé 2026</div>
                            <div style="display:grid; grid-template-columns:repeat(7,1fr); gap:0; text-align:center;">
                                <span style="font-size:0.2rem; color:#8e8e93;">L</span><span style="font-size:0.2rem; color:#8e8e93;">M</span><span style="font-size:0.2rem; color:#8e8e93;">M</span><span style="font-size:0.2rem; color:#8e8e93;">J</span><span style="font-size:0.2rem; color:#8e8e93;">V</span><span style="font-size:0.2rem; color:#8e8e93;">S</span><span style="font-size:0.2rem; color:#ff3b30;">D</span>
                                <span style="font-size:0.22rem; color:#1c1c1e;">2</span><span style="font-size:0.22rem; color:#1c1c1e;">3</span><span style="font-size:0.22rem; color:#1c1c1e;">4</span><span style="font-size:0.22rem; color:#1c1c1e;">5</span><span style="font-size:0.22rem; color:#1c1c1e;">6</span><span style="font-size:0.22rem; color:#8e8e93;">7</span><span style="font-size:0.22rem; color:#ff3b30;">8</span>
                            </div>
                        </div>
                        <div style="background:#fff; border-radius:4px; padding:4px 5px; display:flex; align-items:center; gap:4px; box-shadow:0 1px 2px rgba(0,0,0,0.04); margin-bottom:3px;"><div style="width:2px; height:12px; border-radius:1px; background:#6366f1;"></div><div><div style="font-size:0.28rem; font-weight:600; color:#1c1c1e;">Reyinyon</div><div style="font-size:0.2rem; color:#8e8e93;">10:00</div></div></div>
                        <div style="background:#fff; border-radius:4px; padding:4px 5px; display:flex; align-items:center; gap:4px; box-shadow:0 1px 2px rgba(0,0,0,0.04);"><div style="width:2px; height:12px; border-radius:1px; background:#34c759;"></div><div><div style="font-size:0.28rem; font-weight:600; color:#1c1c1e;">Espò</div><div style="font-size:0.2rem; color:#8e8e93;">14:00</div></div></div>
                    </div>
                </div>
                <span class="thumb-label">Ti Kalandriyé</span>
            </div>
        </div>
        <a href="<?= url('portfolio') ?>" class="btn btn-primary">Tout voir <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<!-- Stats rapides -->
<section class="section-padding dark-box">
    <div class="stats-row">
        <div class="stat-box"><i class="fa-solid fa-check-double"></i><strong class="counter" data-target="7">7</strong><span>Projets</span></div>
        <div class="stat-box"><i class="fa-solid fa-certificate"></i><strong class="counter" data-target="5">5</strong><span>Certifications</span></div>
        <div class="stat-box"><i class="fa-solid fa-graduation-cap"></i><strong class="counter" data-target="2">2</strong><span>Années d'Études</span></div>
    </div>
</section>

<!-- CTA Contact -->
<section id="contact" class="section-padding teaser-section">
    <div class="teaser-block cta-contact-block">
        <div class="graffiti-label"><i class="fa-solid fa-envelope"></i> CONTACT</div>
        <h2 class="teaser-heading">Un projet ? <span class="gradient-text">Parlons-en.</span></h2>
        <p class="teaser-desc">J'suis toujours chaud pour un nouveau défi. Envoyez un message et on construit ensemble.</p>
        <a href="<?= url('contact') ?>" class="btn btn-primary btn-large">Me Contacter <i class="fa-solid fa-paper-plane"></i></a>
    </div>
</section>
