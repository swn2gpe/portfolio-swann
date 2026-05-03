<?php
/**
 * ContactController — Formulaire de contact (GET = afficher, POST = traiter)
 */
class ContactController extends Controller
{
    public function index(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }

        $this->render('contact', [
            'title'       => 'Contact | Swann Phibel',
            'currentPage' => 'contact',
            'status'      => $_GET['status'] ?? null,
            'msg'         => $_GET['msg'] ?? null,
        ]);
    }

    /**
     * Traite l'envoi du formulaire de contact
     */
    private function store(): void
    {
        // Protection CSRF : vérifier le token
        if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            $this->redirect('contact', ['status' => 'error', 'msg' => 'Session expirée. Veuillez réessayer.']);
            return;
        }

        // Honeypot anti-bot : si le champ caché est rempli, c'est un bot
        if (!empty($_POST['website'] ?? '')) {
            $this->redirect('contact', ['status' => 'success']);
            return;
        }

        // Rate limiting : max 3 envois par session en 5 minutes
        $now = time();
        if (!isset($_SESSION['contact_timestamps'])) {
            $_SESSION['contact_timestamps'] = [];
        }
        $_SESSION['contact_timestamps'] = array_filter(
            $_SESSION['contact_timestamps'],
            fn($ts) => ($now - $ts) < 300
        );
        if (count($_SESSION['contact_timestamps']) >= 3) {
            $this->redirect('contact', ['status' => 'error', 'msg' => 'Trop de messages envoyés. Veuillez patienter quelques minutes.']);
            return;
        }

        $name      = $this->input('name');
        $prenom    = $this->input('prenom');
        $email     = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $message   = $this->input('message');
        $interests = $_POST['interest'] ?? [];

        // Validation : champs obligatoires
        if (empty($name) || empty($prenom) || empty($email) || empty($message)) {
            $this->redirect('contact', ['status' => 'error', 'msg' => 'Veuillez remplir tous les champs obligatoires.']);
            return;
        }

        // Validation : nom et prénom (lettres, espaces, tirets, apostrophes uniquement)
        if (!preg_match("/^[a-zA-ZÀ-ÿ\s\-']{2,50}$/u", $name)) {
            $this->redirect('contact', ['status' => 'error', 'msg' => 'Le nom ne doit contenir que des lettres (2 à 50 caractères).']);
            return;
        }
        if (!preg_match("/^[a-zA-ZÀ-ÿ\s\-']{2,50}$/u", $prenom)) {
            $this->redirect('contact', ['status' => 'error', 'msg' => 'Le prénom ne doit contenir que des lettres (2 à 50 caractères).']);
            return;
        }

        // Validation : email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirect('contact', ['status' => 'error', 'msg' => "L'adresse email n'est pas valide."]);
            return;
        }
        if (strlen($email) > 100) {
            $this->redirect('contact', ['status' => 'error', 'msg' => "L'adresse email est trop longue."]);
            return;
        }

        // Validation : message (longueur entre 10 et 2000 caractères)
        if (mb_strlen($message) < 10 || mb_strlen($message) > 2000) {
            $this->redirect('contact', ['status' => 'error', 'msg' => 'Le message doit contenir entre 10 et 2000 caractères.']);
            return;
        }

        // Validation : intérêts (seulement les valeurs autorisées)
        $allowedInterests = ['Site Web', 'Application Mobile', 'Branding', 'Développement', 'Autre'];
        $interests = array_filter(
            is_array($interests) ? $interests : [],
            fn($i) => in_array($i, $allowedInterests, true)
        );

        // Sauvegarde + notification
        $model = new ContactModel();

        try {
            $model->save($name, $prenom, $email, $message, $interests);
            $model->sendNotificationEmail($name, $prenom, $email, $message, $interests);
            $_SESSION['contact_timestamps'][] = $now;
            unset($_SESSION['csrf_token']);
            $this->redirect('contact', ['status' => 'success']);
        } catch (\Exception $e) {
            error_log('[PORTFOLIO CONTACT] ' . $e->getMessage());
            $this->redirect('contact', ['status' => 'error', 'msg' => 'Erreur lors de l\'enregistrement. Veuillez réessayer.']);
        }
    }
}
