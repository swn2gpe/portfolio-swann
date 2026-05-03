<?php
/**
 * MessageModel — CRUD admin pour les messages de contact
 */
class MessageModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->ensureStatutColumn();
    }

    /**
     * Vérifie que la colonne 'statut' existe, sinon la crée
     */
    private function ensureStatutColumn(): void
    {
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM me_contacter LIKE 'statut'");
            if ($stmt->rowCount() === 0) {
                $this->db->exec("ALTER TABLE me_contacter ADD COLUMN statut VARCHAR(20) DEFAULT 'non_lu'");
            }
        } catch (PDOException $e) {
            // Silently ignore if table doesn't exist yet
        }
    }

    /**
     * Récupère les messages filtrés par statut
     */
    public function getAll(string $filter = 'all'): array
    {
        $sql = "SELECT * FROM me_contacter";
        $params = [];

        if ($filter !== 'all') {
            $sql .= " WHERE statut = ?";
            $params[] = $filter;
        }
        $sql .= " ORDER BY date_envoi DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Statistiques par statut
     */
    public function getStats(): array
    {
        $stats = [];
        foreach (['non_lu', 'lu', 'traite'] as $statut) {
            $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM me_contacter WHERE statut = ?");
            $stmt->execute([$statut]);
            $stats[$statut] = (int) $stmt->fetchColumn();
        }
        $stmt = $this->db->query("SELECT COUNT(*) FROM me_contacter");
        $stats['total'] = (int) $stmt->fetchColumn();
        return $stats;
    }

    /**
     * Supprime un message
     */
    public function delete(int $id): bool
    {
        return $this->db->prepare("DELETE FROM me_contacter WHERE id = ?")->execute([$id]);
    }

    /**
     * Met à jour le statut d'un message
     */
    public function updateStatus(int $id, string $status): bool
    {
        return $this->db->prepare("UPDATE me_contacter SET statut = ? WHERE id = ?")->execute([$status, $id]);
    }
}
