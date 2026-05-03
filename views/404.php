<!-- View: 404.php — Page introuvable -->
<div class="section-padding" style="min-height: 60vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
    <div style="font-size: 8rem; font-weight: 900; font-family: var(--font-heading); background: linear-gradient(135deg, var(--neon-pink), var(--neon-green)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; line-height: 1;">
        404
    </div>
    <h1 style="font-size: 2rem; margin: 20px 0 10px; color: var(--text-white);">Page introuvable</h1>
    <p style="color: var(--text-muted); max-width: 500px; margin-bottom: 40px;">
        Désolé, la page que vous recherchez n'existe pas ou a été déplacée.
    </p>
    <a href="<?= url('home') ?>" class="btn btn-primary">
        <i class="fa-solid fa-house"></i> Retour à l'accueil
    </a>
</div>
