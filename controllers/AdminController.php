<?php
/**
 * AdminController — Back-office gestion des messages
 */
class AdminController extends Controller
{
    /** Identifiants admin (hashés dynamiquement) */
    private array $credentials;

    public function __construct()
    {
        $this->credentials = [
            'admin' => password_hash('gwoparfrit', PASSWORD_DEFAULT),
            'swann' => password_hash('portfolio2026', PASSWORD_DEFAULT),
        ];
    }

    public function index(): void
    {
        // Déconnexion
        if (isset($_GET['logout'])) {
            session_destroy();
            header('Location: ' . url('admin'));
            exit;
        }

        // Non connecté → login
        if (!isset($_SESSION['admin_logged_in'])) {
            $this->handleLogin();
            return;
        }

        // Timeout 2h
        if (isset($_SESSION['admin_login_time']) && (time() - $_SESSION['admin_login_time'] > 7200)) {
            session_destroy();
            header('Location: ' . url('admin', ['timeout' => 1]));
            exit;
        }

        // Actions CRUD
        if (isset($_GET['action'], $_GET['id'])) {
            $this->handleAction($_GET['action'], (int) $_GET['id']);
            return;
        }

        // Dashboard messages
        $this->showMessages();
    }

    /**
     * Gère la connexion admin
     */
    private function handleLogin(): void
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            if (isset($this->credentials[$username]) && password_verify($password, $this->credentials[$username])) {
                $_SESSION['admin_logged_in']  = true;
                $_SESSION['admin_username']   = $username;
                $_SESSION['admin_login_time'] = time();
                header('Location: ' . url('admin'));
                exit;
            }

            $error = 'Identifiants incorrects';
        }

        $this->renderFullPage('admin/login', ['error' => $error]);
    }

    /**
     * Actions : marquer lu / traité / supprimer
     */
    private function handleAction(string $action, int $id): void
    {
        $model = new MessageModel();

        switch ($action) {
            case 'delete':
                $model->delete($id);
                $msgParam = 'deleted';
                break;
            case 'mark_read':
                $model->updateStatus($id, 'lu');
                $msgParam = 'marked';
                break;
            case 'mark_treated':
                $model->updateStatus($id, 'traite');
                $msgParam = 'treated';
                break;
            default:
                $msgParam = '';
                break;
        }

        header('Location: ' . url('admin', ['msg' => $msgParam]));
        exit;
    }

    /**
     * Affiche la liste des messages
     */
    private function showMessages(): void
    {
        $model    = new MessageModel();
        $filter   = $_GET['filter'] ?? 'all';
        $messages = $model->getAll($filter);
        $stats    = $model->getStats();

        $this->renderFullPage('admin/messages', [
            'messages' => $messages,
            'stats'    => $stats,
            'filter'   => $filter,
        ]);
    }
}
