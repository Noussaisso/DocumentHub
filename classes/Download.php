<?php

declare(strict_types=1);

class Download
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Record a download.
     */
    public function log(
        int $userId,
        int $formId,
        string $fileType,
        string $ipAddress
    ): bool {
        $sql = "
            INSERT INTO download_logs
            (user_id, form_id, file_type, ip_address, created_at)
            VALUES
            (:user_id, :form_id, :file_type, :ip_address, NOW())
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId,
            ':form_id' => $formId,
            ':file_type' => $fileType,
            ':ip_address' => $ipAddress
        ]);
    }

    /**
     * Increment template download counter.
     */
    public function incrementFormDownloads(int $formId): bool
    {
        $sql = "
            UPDATE forms
            SET downloads = downloads + 1
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $formId
        ]);
    }

    /**
     * Get total downloads.
     */
    public function getTotalDownloads(): int
    {
        $stmt = $this->db->query("
            SELECT COALESCE(SUM(downloads), 0)
            FROM forms
        ");

        return (int) $stmt->fetchColumn();
    }

    /**
     * Get most downloaded forms.
     */
    public function getMostDownloaded(int $limit = 5): array
    {
        $limit = max(1, min($limit, 50));

        $stmt = $this->db->query("
            SELECT
                id,
                title_ar,
                title_fr,
                title_en,
                downloads
            FROM forms
            ORDER BY downloads DESC
            LIMIT {$limit}
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get download logs.
     */
    public function getLogs(int $limit = 100): array
    {
        $limit = max(1, min($limit, 500));

        $stmt = $this->db->query("
            SELECT
                dl.id,
                dl.user_id,
                dl.form_id,
                dl.file_type,
                dl.ip_address,
                dl.created_at,
                u.name AS user_name,
                f.title_ar,
                f.title_fr,
                f.title_en
            FROM download_logs dl
            LEFT JOIN users u ON u.id = dl.user_id
            INNER JOIN forms f ON f.id = dl.form_id
            ORDER BY dl.created_at DESC
            LIMIT {$limit}
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}