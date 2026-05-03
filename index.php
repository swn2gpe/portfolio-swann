<?php
/**
 * index.php - Front Controller / Routeur
 * Architecture MVC legere fait maison
 *
 * URLs : index.php?page=home | index.php?page=about | ...
 */

session_start();

// --- Autoload simple ---
spl_autoload_register(function (string $class): void {
    $dirs = [
        __DIR__ . '/controllers/',
        __DIR__ . '/models/',
    ];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// --- Helper d'URL ---
function url(string $page, array $params = []): string
{
    $url = 'index.php?page=' . urlencode($page);
    if (!empty($params)) {
        $url .= '&' . http_build_query($params);
    }
    return $url;
}

// --- Table de routage ---
$routes = [
    'home'          => 'HomeController',
    'about'         => 'AboutController',
    'portfolio'     => 'PortfolioController',
    'experience'    => 'ExperienceController',
    'certification' => 'CertificationController',
    'veille'        => 'VeilleController',
    'competences'   => 'CompetencesController',
    'contact'       => 'ContactController',
    'admin'         => 'AdminController',
];

// --- Dispatch ---
$page = $_GET['page'] ?? 'home';

if (isset($routes[$page])) {
    $controllerClass = $routes[$page];
    $controller = new $controllerClass();
    $controller->index();
} else {
    // 404
    http_response_code(404);
    $title       = 'Page introuvable | Swann Phibel';
    $currentPage = '';
    ob_start();
    require __DIR__ . '/views/404.php';
    $viewContent = ob_get_clean();
    require __DIR__ . '/views/layouts/header.php';
    echo $viewContent;
    require __DIR__ . '/views/layouts/footer.php';
}
