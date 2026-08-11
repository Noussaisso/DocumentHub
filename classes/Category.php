<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query(
            "SELECT
                c.*,
                COUNT(f.id) AS forms_count
             FROM categories c
             LEFT JOIN forms f
                ON f.category_id = c.id
             GROUP BY c.id
             ORDER BY c.id ASC"
        );

        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM categories
             WHERE id = :id
             LIMIT 1"
        );

        $stmt->execute([
            ':id' => $id
        ]);

        $category = $stmt->fetch();

        return $category ?: null;
    }
}