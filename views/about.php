<!-- View: about.php — Page À propos -->
<div class="section-padding">
    <div class="page-header">
        <h1>À propos de moi</h1>
        <p>Formation • Philosophie • Objectifs</p>
    </div>

    <section class="about-grid">
        <div class="about-image">
            <div class="hero-image-placeholder">
                <div class="code-terminal">
                    <div class="terminal-header">
                        <span class="terminal-dot dot-red"></span>
                        <span class="terminal-dot dot-yellow"></span>
                        <span class="terminal-dot dot-green"></span>
                        <span class="terminal-title">about.json</span>
                    </div>
                    <div class="terminal-body">
                        <div class="code-line"><span class="code-punctuation">{</span></div>
                        <div class="code-line">&nbsp;&nbsp;<span class="code-key">"nom"</span>: <span class="code-string">"Swann Phibel"</span>,</div>
                        <div class="code-line">&nbsp;&nbsp;<span class="code-key">"role"</span>: <span class="code-string">"Développeur Web"</span>,</div>
                        <div class="code-line">&nbsp;&nbsp;<span class="code-key">"formation"</span>: <span class="code-string">"BTS SIO"</span>,</div>
                        <div class="code-line">&nbsp;&nbsp;<span class="code-key">"localisation"</span>: <span class="code-string">"Guadeloupe 🇬🇵"</span>,</div>
                        <div class="code-line">&nbsp;&nbsp;<span class="code-key">"stack"</span>: [</div>
                        <div class="code-line">&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-string">"PHP"</span>, <span class="code-string">"JavaScript"</span>,</div>
                        <div class="code-line">&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-string">"CSS3"</span>, <span class="code-string">"MySQL"</span>,</div>
                        <div class="code-line">&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-string">"Python"</span>, <span class="code-string">"C#"</span></div>
                        <div class="code-line">&nbsp;&nbsp;],</div>
                        <div class="code-line">&nbsp;&nbsp;<span class="code-key">"passions"</span>: [</div>
                        <div class="code-line">&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-string">"IA"</span>, <span class="code-string">"UI/UX"</span>, <span class="code-string">"Web"</span></div>
                        <div class="code-line">&nbsp;&nbsp;],</div>
                        <div class="code-line">&nbsp;&nbsp;<span class="code-key">"disponible"</span>: <span class="code-keyword">true</span></div>
                        <div class="code-line"><span class="code-punctuation">}</span></div>
                        <div class="code-line"><span class="code-cursor">▊</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="about-text">
            <h2>Hello! je suis <span class="gradient-text">Swann Phibel</span></h2>
            <p>Actuellement en BTS Services Informatiques aux Organisations, je suis passionné par le développement web et les nouvelles technologies. Je cherche un stage pour développer mes compétences en entreprise.</p>
            <p>Mon objectif est de contribuer à des projets ambitieux où je peux mettre en pratique mes compétences techniques tout en continuant à apprendre auprès de professionnels expérimentés.</p>
            <div class="stats-row" style="border:none; padding-top:20px; justify-content: start; gap: 40px;">
                <div><strong>5</strong> <span>Certifications</span></div>
                <div><strong>BTS</strong> <span>En cours</span></div>
            </div>
        </div>
    </section>

    <section class="values-section">
        <div class="sidebar-title" style="margin-top: 80px;">
            <span>EXTRA</span>
            <h3>En Détails</h3>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <h4>Philosophie</h4>
                <p>Avec un esprit créatif et une approche analytique, je suis constamment à la recherche de solutions innovantes pour relever les défis numériques. J'aime apprendre et travailler en équipe.</p>
            </div>
            <div class="value-card">
                <h4>Objectifs</h4>
                <p>Mon objectif est de contribuer à des projets ambitieux où je peux mettre en pratique mes compétences techniques tout en continuant à apprendre auprès de professionnels expérimentés.</p>
            </div>
            <div class="value-card">
                <h4>Centres d'intérêt</h4>
                <p>Intelligence Artificielle, innovations technologiques, design centré utilisateur, et tout ce qui touche à l'univers du web moderne. Je suis également passionné par la culture créole.</p>
            </div>
        </div>
    </section>

    <div class="center" style="margin-top: 80px; display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
        <a href="docs/cv-swann-phibel.pdf" download class="btn btn-outline"><i class="fa-solid fa-download"></i> Télécharger mon CV</a>
        <a href="<?= url('contact') ?>" class="btn btn-primary">Travailler avec moi</a>
    </div>
</div>
