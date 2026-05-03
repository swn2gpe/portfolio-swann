<?php
/**
 * Security — Classe utilitaire de sécurisation des formulaires
 * 
 * Fonctionnalités :
 *  - Tokens CSRF (anti-falsification de requêtes)
 *  - Sanitization des entrées (anti-XSS)
 *  - Rate limiting par IP (anti-brute force)
 *  - Honeypot (anti-spam bots)
 *  - Validation courante (email, longueur, etc.)
 */
class Security
{
    // =============================================
    //  CSRF — Cross-Site Request Forgery Protection
    // =============================================

    /**
     * Génère un token CSRF et le stocke en session.
     * Retourne le HTML du champ hidden à inclure dans un formulaire.
     */
    public static function csrfField(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        $_SESSION['csrf_time']  = time();
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    /**
     * Vérifie le token CSRF soumis dans le POST.
     * Expire après $maxAge secondes (défaut : 1 heure).
     */
    public static function verifyCsrf(int $maxAge = 3600): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $token = $_POST['csrf_token'] ?? '';
        $stored = $_SESSION['csrf_token'] ?? '';
        $time   = $_SESSION['csrf_time'] ?? 0;

        // Invalider le token après vérification (usage unique)
        unset($_SESSION['csrf_token'], $_SESSION['csrf_time']);

        if (empty($token) || empty($stored)) {
            return false;
        }
        if (!hash_equals($stored, $token)) {
            return false;
        }
        if ((time() - $time) > $maxAge) {
            return false;
        }
        return true;
    }

    // =============================================
    //  HONEYPOT — Anti-bot invisible
    // =============================================

    /**
     * Retourne le HTML du champ honeypot (invisible pour l'utilisateur).
     * Si un bot le remplit, on rejette la soumission.
     */
    public static function honeypotField(): string
    {
        return '<div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">'
             . '<input type="text" name="website_url" tabindex="-1" autocomplete="off" value="">'
             . '</div>';
    }

    /**
     * Vérifie que le honeypot est vide (un bot l'aurait rempli).
     */
    public static function verifyHoneypot(): bool
    {
        return empty($_POST['website_url'] ?? '');
    }

    // =============================================
    //  RATE LIMITING — Anti brute-force par IP
    // =============================================

    /**
     * Vérifie si l'IP courante n'a pas dépassé la limite de tentatives.
     * @param string $action  Identifiant de l'action (ex: 'login', 'contact')
     * @param int    $max     Nombre max de tentatives
     * @param int    $window  Fenêtre de temps en secondes
     */
    public static function rateLimit(string $action, int $max = 5, int $window = 300): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $key = 'rate_' . $action;
        $now = time();

        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [];
        }

        // Nettoyer les anciennes tentatives
        $_SESSION[$key] = array_filter($_SESSION[$key], fn($t) => ($now - $t) < $window);

        if (count($_SESSION[$key]) >= $max) {
            return false; // Limite atteinte
        }

        $_SESSION[$key][] = $now;
        return true;
    }

    /**
     * Retourne le nombre de secondes restantes avant la fin du blocage.
     */
    public static function rateLimitRemaining(string $action, int $window = 300): int
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $key = 'rate_' . $action;
        if (empty($_SESSION[$key])) return 0;

        $oldest = min($_SESSION[$key]);
        $remaining = $window - (time() - $oldest);
        return max(0, $remaining);
    }

    // =============================================
    //  SANITIZATION — Nettoyage des entrées
    // =============================================

    /**
     * Nettoie une chaîne texte : trim + strip_tags + htmlspecialchars
     */
    public static function clean(string $value): string
    {
        return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Nettoie et valide une adresse email.
     * Retourne l'email nettoyé ou une chaîne vide si invalide.
     */
    public static function cleanEmail(string $value): string
    {
        $email = filter_var(trim($value), FILTER_SANITIZE_EMAIL);
        return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '';
    }

    /**
     * Nettoie un entier.
     */
    public static function cleanInt($value): int
    {
        return (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }

    /**
     * Nettoie un numéro de téléphone (garde chiffres, +, espaces, tirets).
     */
    public static function cleanPhone(string $value): string
    {
        return preg_replace('/[^\d\+\-\s\(\)]/', '', trim($value));
    }

    /**
     * Nettoie une date au format Y-m-d.
     */
    public static function cleanDate(string $value): string
    {
        $d = \DateTime::createFromFormat('Y-m-d', trim($value));
        return ($d && $d->format('Y-m-d') === trim($value)) ? trim($value) : '';
    }

    // =============================================
    //  VALIDATION
    // =============================================

    /**
     * Vérifie la longueur d'une chaîne.
     */
    public static function checkLength(string $value, int $min = 1, int $max = 255): bool
    {
        $len = mb_strlen($value, 'UTF-8');
        return $len >= $min && $len <= $max;
    }

    /**
     * Vérifie la robustesse d'un mot de passe.
     * Au minimum 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre.
     */
    public static function validatePassword(string $password): array
    {
        $errors = [];
        if (strlen($password) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins une majuscule.';
        }
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins une minuscule.';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins un chiffre.';
        }
        return $errors;
    }

    // =============================================
    //  HEADERS DE SÉCURITÉ
    // =============================================

    /**
     * Envoie les headers HTTP de sécurité.
     */
    public static function setSecurityHeaders(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }

    // =============================================
    //  SESSION SÉCURISÉE
    // =============================================

    /**
     * Démarre une session sécurisée avec les bons paramètres.
     */
    public static function startSecureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', '1');
            ini_set('session.cookie_samesite', 'Strict');
            ini_set('session.use_strict_mode', '1');
            session_start();
        }
    }
}
