<?php
/**
 * Controller — Classe de base
 * Fournit render(), redirect() et helpers aux contrôleurs enfants
 */
class Controller
{
    /**
     * Rend une vue avec le layout (header + contenu + footer)
     *
     * @param string $view  Chemin relatif de la vue (ex: 'home', 'admin/messages')
     * @param array  $data  Variables à passer à la vue
     */
    protected function render(string $view, array $data = []): void
    {
        // Rendre les données disponibles dans la vue
        extract($data);

        // Capturer le contenu de la vue
        ob_start();
        require __DIR__ . "/../views/{$view}.php";
        $viewContent = ob_get_clean();

        // Injecter dans le layout
        require __DIR__ . '/../views/layouts/header.php';
        echo $viewContent;
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Rend une vue complète sans layout (pages autonomes : admin login, 404…)
     */
    protected function renderFullPage(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . "/../views/{$view}.php";
    }

    /**
     * Redirige vers une page du routeur
     */
    protected function redirect(string $page, array $params = []): void
    {
        header('Location: ' . url($page, $params));
        exit;
    }

    /**
     * Retourne les données POST nettoyées
     */
    protected function input(string $key, string $default = ''): string
    {
        $value = $_POST[$key] ?? $default;
        return htmlspecialchars(strip_tags(trim($value)));
    }
}
