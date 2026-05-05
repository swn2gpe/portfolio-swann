<?php
/**
 * ContactModel — Gestion des messages de contact
 */
class ContactModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->ensureTableExists();
    }

    private function ensureTableExists(): void
    {
        $this->db->exec(
            "CREATE TABLE IF NOT EXISTS me_contacter (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                nom VARCHAR(100) NOT NULL,
                prenom VARCHAR(100) NOT NULL,
                email VARCHAR(150) NOT NULL,
                message TEXT NOT NULL,
                interets JSON DEFAULT NULL,
                date_envoi DATETIME NOT NULL,
                statut VARCHAR(20) NOT NULL DEFAULT 'non_lu'
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
        // Ajouter les colonnes manquantes si la table existe déjà sans elles
        foreach ([
            "ALTER TABLE me_contacter ADD COLUMN IF NOT EXISTS prenom VARCHAR(100) NOT NULL DEFAULT '' AFTER nom",
            "ALTER TABLE me_contacter ADD COLUMN IF NOT EXISTS interets JSON DEFAULT NULL",
        ] as $migration) {
            try {
                $this->db->exec($migration);
            } catch (\Exception $e) {
                // Colonne déjà présente ou moteur non supporté — ignoré
            }
        }
    }

    /**
     * Enregistre un nouveau message de contact
     */
    public function save(string $nom, string $prenom, string $email, string $message, array $interests = []): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO me_contacter (nom, prenom, email, message, interets, date_envoi) VALUES (?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $nom, $prenom, $email, $message,
            !empty($interests) ? json_encode($interests, JSON_UNESCAPED_UNICODE) : null,
            date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Envoie un email de notification au propriétaire du portfolio
     */
    public function sendNotificationEmail(string $nom, string $prenom, string $email, string $message, array $interests = []): bool
    {
        // Protection contre l'injection d'en-têtes email
        $safeEmail  = str_replace(["\r", "\n"], '', $email);
        $safeNom    = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
        $safePrenom = htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8');

        $to      = 'swannphibel9@gmail.com';
        $subject = "📬 Nouveau message portfolio — $safePrenom $safeNom";

        $interestTags = implode('', array_map(function ($i) {
            return "<span style='background:rgba(255,0,85,0.15);color:#FF0055;padding:6px 14px;border-radius:20px;font-size:13px;font-weight:500;border:1px solid rgba(255,0,85,0.3);'>" . htmlspecialchars($i) . "</span>";
        }, $interests ?: ['Non spécifié']));

        $body = "
        <html>
        <head>
            <style>
                body{font-family:'Segoe UI',Arial,sans-serif;background:#0d0d0d;color:#fff;margin:0;padding:0}
                .container{max-width:600px;margin:20px auto;background:#1a1a1a;border-radius:12px;overflow:hidden;border:1px solid #333}
                .header{background:linear-gradient(135deg,#FF0055,#ff3377);padding:30px;text-align:center}
                .header h1{margin:0;font-size:24px;color:#fff;font-weight:700}
                .header p{margin:8px 0 0;color:rgba(255,255,255,0.85);font-size:14px}
                .content{padding:30px}
                .field{margin-bottom:20px}
                .field-label{font-size:11px;text-transform:uppercase;letter-spacing:1.5px;color:#FF0055;font-weight:600;margin-bottom:6px}
                .field-value{font-size:16px;color:#e0e0e0;line-height:1.6;background:rgba(255,255,255,0.04);padding:12px 16px;border-radius:8px;border-left:3px solid #FF0055}
                .tags{display:flex;gap:8px;flex-wrap:wrap}
                .footer{padding:20px 30px;background:rgba(255,255,255,0.02);border-top:1px solid #333;text-align:center}
                .footer p{margin:0;font-size:12px;color:#666}
                .reply-btn{display:inline-block;margin-top:15px;background:linear-gradient(135deg,#FF0055,#ff3377);color:#fff;text-decoration:none;padding:12px 30px;border-radius:8px;font-weight:600;font-size:14px}
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>✉️ Nouveau message</h1>
                    <p>Quelqu'un t'a contacté via ton portfolio !</p>
                </div>
                <div class='content'>
                    <div class='field'>
                        <div class='field-label'>Expéditeur</div>
                        <div class='field-value'>$safePrenom $safeNom</div>
                    </div>
                    <div class='field'>
                        <div class='field-label'>Email</div>
                        <div class='field-value'><a href='mailto:$safeEmail' style='color:#FF0055;text-decoration:none;'>$safeEmail</a></div>
                    </div>
                    <div class='field'>
                        <div class='field-label'>Intérêts</div>
                        <div class='field-value'><div class='tags'>$interestTags</div></div>
                    </div>
                    <div class='field'>
                        <div class='field-label'>Message</div>
                        <div class='field-value'>" . nl2br(htmlspecialchars($message ?: 'Aucun message', ENT_QUOTES, 'UTF-8')) . "</div>
                    </div>
                </div>
                <div class='footer'>
                    <p>Reçu le " . date('d/m/Y à H:i') . "</p>
                    <a href='mailto:$safeEmail' class='reply-btn'>Répondre à $safePrenom</a>
                </div>
            </div>
        </body>
        </html>";

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: Portfolio Swann <noreply@portfolio-swann.alwaysdata.net>\r\n";
        $headers .= "Reply-To: $safeEmail\r\n";

        return @mail($to, $subject, $body, $headers);
    }
}
