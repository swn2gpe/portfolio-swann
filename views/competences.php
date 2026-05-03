<!-- View: competences.php — Tableau de synthèse BTS SIO -->

<?php
$competences = [
    ['id' => 'gpi', 'short' => 'GPI', 'label' => 'Gestion du patrimoine informatique'],
    ['id' => 'rai', 'short' => 'RAI', 'label' => 'Réponse aux incidents et demandes'],
    ['id' => 'dpl', 'short' => 'DPL', 'label' => 'Développement de la présence en ligne'],
    ['id' => 'tmp', 'short' => 'TMP', 'label' => 'Travail en mode projet'],
    ['id' => 'mds', 'short' => 'MDS', 'label' => 'Mise à disposition d\'un service'],
    ['id' => 'odp', 'short' => 'ODP', 'label' => 'Organisation du développement professionnel'],
];

$sections = [
    [
        'label' => 'Réalisations en cours de formation',
        'rows'  => [
            ['title' => 'Application de gestion des absences', 'period' => '03/11/25 → 02/03/26', 'gpi' => 0, 'rai' => 1, 'dpl' => 0, 'tmp' => 1, 'mds' => 1, 'odp' => 0],
            ['title' => 'Voiti Nèf',                          'period' => '10/01/25 → 07/02/25', 'gpi' => 0, 'rai' => 0, 'dpl' => 1, 'tmp' => 0, 'mds' => 0, 'odp' => 0],
            ['title' => 'Abstensia',                          'period' => '11/09/25 → 16/10/25', 'gpi' => 0, 'rai' => 1, 'dpl' => 0, 'tmp' => 1, 'mds' => 1, 'odp' => 0],
            ['title' => 'Projet Voyage',                      'period' => '21/03/25 → 09/05/25', 'gpi' => 0, 'rai' => 0, 'dpl' => 1, 'tmp' => 0, 'mds' => 0, 'odp' => 0],
            ['title' => 'Gestion de stock',                   'period' => '18/11/25 → 02/12/25', 'gpi' => 0, 'rai' => 1, 'dpl' => 0, 'tmp' => 0, 'mds' => 0, 'odp' => 0],
            ['title' => 'Borne de commande fast food',        'period' => '17/03/26 → 21/04/26', 'gpi' => 0, 'rai' => 1, 'dpl' => 0, 'tmp' => 0, 'mds' => 1, 'odp' => 0],
            ['title' => 'Création compte LinkedIn',           'period' => '03/02/25 → 05/02/25', 'gpi' => 0, 'rai' => 0, 'dpl' => 0, 'tmp' => 0, 'mds' => 0, 'odp' => 1],
        ],
    ],
    [
        'label' => 'Milieu professionnel — 1ère année',
        'rows'  => [
            ['title' => 'Chatbot en Python', 'period' => '12/05/25 → 21/06/25', 'gpi' => 0, 'rai' => 1, 'dpl' => 0, 'tmp' => 1, 'mds' => 1, 'odp' => 0],
        ],
    ],
    [
        'label' => 'Milieu professionnel — 2ème année',
        'rows'  => [
            ['title' => 'Interface de gestion des contacts',      'period' => '08/12/25 → 15/12/25', 'gpi' => 1, 'rai' => 0, 'dpl' => 1, 'tmp' => 0, 'mds' => 0, 'odp' => 1],
            ['title' => 'Amélioration ERP & CRM Dolibarr',        'period' => '15/12/25 → 16/01/26', 'gpi' => 0, 'rai' => 1, 'dpl' => 1, 'tmp' => 1, 'mds' => 1, 'odp' => 0],
        ],
    ],
];
?>

<div class="section-padding">

    <div class="page-header">
        <h1>Tableau de <span class="gradient-text">Compétences</span></h1>
        <p>BTS SIO SLAM — Synthèse des réalisations professionnelles</p>
    </div>

    <!-- Légende des compétences -->
    <div class="comp-legend">
        <?php foreach ($competences as $c): ?>
        <div class="comp-legend-item">
            <span class="comp-badge comp-<?= $c['id'] ?>"><?= $c['short'] ?></span>
            <span class="comp-legend-label"><?= $c['label'] ?></span>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Tableau -->
    <div class="comp-table-wrapper">
        <table class="comp-table">
            <thead>
                <tr>
                    <th class="col-realisation">Réalisation</th>
                    <th class="col-period">Période</th>
                    <?php foreach ($competences as $c): ?>
                    <th class="col-comp" title="<?= htmlspecialchars($c['label']) ?>">
                        <span class="comp-badge comp-<?= $c['id'] ?>"><?= $c['short'] ?></span>
                    </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sections as $section): ?>
                <tr class="section-row">
                    <td colspan="8" class="section-label">
                        <i class="fa-solid fa-chevron-right"></i> <?= htmlspecialchars($section['label']) ?>
                    </td>
                </tr>
                <?php foreach ($section['rows'] as $row): ?>
                <tr class="data-row">
                    <td class="cell-realisation"><?= htmlspecialchars($row['title']) ?></td>
                    <td class="cell-period"><?= htmlspecialchars($row['period']) ?></td>
                    <?php foreach ($competences as $c): ?>
                    <td class="cell-check <?= $row[$c['id']] ? 'is-checked' : '' ?>">
                        <?php if ($row[$c['id']]): ?>
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        <?php endif; ?>
                    </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Téléchargement -->
    <div class="center" style="margin-top: 50px; margin-bottom: 10px;">
        <a href="docs/swann_phibel_tableau_de_synthese.pdf" download class="btn btn-outline">
            <i class="fa-solid fa-download"></i> Télécharger le tableau de synthèse
        </a>
    </div>

    <!-- Compteur de compétences -->
    <div class="comp-stats">
        <div class="sidebar-title" style="margin-top: 60px; margin-bottom: 30px;">
            <span>STATS</span>
            <h3>Vue d'ensemble</h3>
        </div>
        <div class="comp-stats-grid">
            <?php
            foreach ($competences as $c) {
                $count = 0;
                foreach ($sections as $section) {
                    foreach ($section['rows'] as $row) {
                        if ($row[$c['id']]) $count++;
                    }
                }
                echo "<div class='comp-stat-card'>";
                echo "<span class='comp-badge comp-{$c['id']}'>{$c['short']}</span>";
                echo "<strong class='comp-stat-count'>{$count}</strong>";
                echo "<span class='comp-stat-label'>" . htmlspecialchars($c['label']) . "</span>";
                echo "</div>";
            }
            ?>
        </div>
    </div>

</div>
