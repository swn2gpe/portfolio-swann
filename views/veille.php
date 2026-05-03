<!-- View: veille.php — Page Veille Technologique -->
<div class="section-padding">
    <div class="page-header">
        <h1>Veille Technologique</h1>
        <p>Suivre les dernières tendances et innovations tech</p>
    </div>

    <!-- Filtres par thème -->
    <div class="veille-filters">
        <button class="filter-btn active" data-filter="all">
            <i class="fa-solid fa-globe"></i> Tous
        </button>
        <button class="filter-btn" data-filter="ia">
            <i class="fa-solid fa-brain"></i> IA
        </button>
        <button class="filter-btn" data-filter="cybersecurity">
            <i class="fa-solid fa-shield-halved"></i> Cybersécurité
        </button>
        <button class="filter-btn" data-filter="web_dev">
            <i class="fa-solid fa-code"></i> Web Dev
        </button>
        <button class="filter-btn" data-filter="cloud">
            <i class="fa-solid fa-cloud"></i> Cloud
        </button>
    </div>

    <!-- Grille de widgets par thème -->
    <div class="veille-grid">
        <?php foreach ($veille as $categoryKey => $category): ?>
        <div class="veille-category" data-category="<?= $categoryKey ?>">
            <div class="category-header" style="border-left: 4px solid <?= $category['color'] ?>;">
                <i class="fa-solid <?= $category['icon'] ?>" style="color: <?= $category['color'] ?>;"></i>
                <h2><?= $category['title'] ?></h2>
                <span class="article-count"><?= count($category['articles']) ?> articles</span>
            </div>

            <div class="articles-grid">
                <?php foreach ($category['articles'] as $article): ?>
                <article class="veille-card">
                    <div class="card-header">
                        <span class="article-date">
                            <i class="fa-regular fa-calendar"></i> <?= $article['date'] ?>
                        </span>
                        <span class="article-source"><?= $article['source'] ?></span>
                    </div>
                    
                    <h3 class="article-title"><?= $article['title'] ?></h3>
                    <p class="article-description"><?= $article['description'] ?></p>
                    
                    <div class="article-tags">
                        <?php foreach ($article['tags'] as $tag): ?>
                        <span class="tag-pill" style="background: <?= $category['color'] ?>22; color: <?= $category['color'] ?>;">
                            <?= $tag ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                    
                    <a href="<?= $article['url'] ?>" class="article-link" target="_blank" rel="noopener">
                        Lire l'article <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Call to action -->
    <div class="center" style="margin-top: 80px;">
        <p style="color: var(--text-muted); margin-bottom: 20px;">
            Vous avez une ressource intéressante à partager ?
        </p>
        <a href="<?= url('contact') ?>" class="btn btn-outline">Me suggérer une ressource</a>
    </div>
</div>

<script>
// Script simple pour les filtres de veille
document.addEventListener('DOMContentLoaded', () => {
    const filterBtns = document.querySelectorAll('.veille-filters .filter-btn');
    const categories = document.querySelectorAll('.veille-category');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');

            categories.forEach(cat => {
                if (filter === 'all' || cat.getAttribute('data-category') === filter) {
                    cat.classList.remove('hidden');
                    setTimeout(() => cat.style.opacity = '1', 10);
                    cat.style.display = 'block';
                } else {
                    cat.style.opacity = '0';
                    setTimeout(() => cat.style.display = 'none', 300);
                    cat.classList.add('hidden');
                }
            });
        });
    });
});
</script>
