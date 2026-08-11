<?php

declare(strict_types=1);
require_once __DIR__ . '/Database.php';

class Form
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
                f.*,
                c.name_ar,
                c.name_fr,
                c.name_en
             FROM forms f
             INNER JOIN categories c
                ON c.id = f.category_id
             WHERE f.status = 'active'
             ORDER BY f.featured DESC,
                      f.created_at DESC"
        );

        return $stmt->fetchAll();
    }


    public function getFeatured(int $limit = 6): array
    {
        $limit = max(1, min($limit, 20));

        $stmt = $this->db->query(
            "SELECT
                f.*,
                c.name_ar,
                c.name_fr,
                c.name_en
             FROM forms f
             INNER JOIN categories c
                ON c.id = f.category_id
             WHERE f.featured = 1
               AND f.status = 'active'
             ORDER BY f.created_at DESC
             LIMIT {$limit}"
        );

        return $stmt->fetchAll();
    }


    public function getLatest(int $limit = 8): array
    {
        $limit = max(1, min($limit, 20));

        $stmt = $this->db->query(
            "SELECT
                f.*,
                c.name_ar,
                c.name_fr,
                c.name_en
             FROM forms f
             INNER JOIN categories c
                ON c.id = f.category_id
             WHERE f.status = 'active'
             ORDER BY f.created_at DESC
             LIMIT {$limit}"
        );

        return $stmt->fetchAll();
    }


    public function getStats(): array
    {
        $stmt = $this->db->query(
            "SELECT
                COUNT(*) AS total_templates,
                COALESCE(SUM(downloads), 0) AS total_downloads,
                COALESCE(SUM(views), 0) AS total_views
             FROM forms
             WHERE status = 'active'"
        );

        $forms = $stmt->fetch();


        $stmt = $this->db->query(
            "SELECT COUNT(*) AS total_categories
             FROM categories"
        );

        $categories = $stmt->fetch();


        $stmt = $this->db->query(
            "SELECT COUNT(*) AS total_users
             FROM users"
        );

        $users = $stmt->fetch();


        return [
            'total_templates' =>
                (int)$forms['total_templates'],

            'total_downloads' =>
                (int)$forms['total_downloads'],

            'total_views' =>
                (int)$forms['total_views'],

            'total_categories' =>
                (int)$categories['total_categories'],

            'total_users' =>
                (int)$users['total_users']
        ];
    }


    public function search(
        string $query,
        int $categoryId = 0
    ): array {

        $query = trim($query);

        if ($query === '') {
            return $this->searchByCategory(
                $categoryId
            );
        }


        $sql = "
            SELECT
                f.*,
                c.name_ar,
                c.name_fr,
                c.name_en

            FROM forms f

            INNER JOIN categories c
                ON c.id = f.category_id

            WHERE f.status = 'active'

            AND (
                f.title_ar LIKE :search
                OR f.title_fr LIKE :search
                OR f.title_en LIKE :search

                OR f.description_ar LIKE :search
                OR f.description_fr LIKE :search
                OR f.description_en LIKE :search

                OR c.name_ar LIKE :search
                OR c.name_fr LIKE :search
                OR c.name_en LIKE :search
            )
        ";


        $params = [
            ':search' => '%' . $query . '%'
        ];


        if ($categoryId > 0) {

            $sql .= "
                AND f.category_id = :category_id
            ";

            $params[':category_id'] =
                $categoryId;
        }


        $sql .= "
            ORDER BY
                f.featured DESC,
                f.downloads DESC,
                f.created_at DESC
        ";


        $stmt =
            $this->db->prepare($sql);

        $stmt->execute($params);

        return $stmt->fetchAll();
    }


    public function searchByCategory(
        int $categoryId
    ): array {

        if ($categoryId <= 0) {
            return $this->getAll();
        }


        $stmt = $this->db->prepare(
            "SELECT
                f.*,
                c.name_ar,
                c.name_fr,
                c.name_en

             FROM forms f

             INNER JOIN categories c
                ON c.id = f.category_id

             WHERE f.category_id = :category_id
               AND f.status = 'active'

             ORDER BY
                f.featured DESC,
                f.downloads DESC,
                f.created_at DESC"
        );


        $stmt->execute([
            ':category_id' =>
                $categoryId
        ]);


        return $stmt->fetchAll();
    }


    public function find(
        int $id
    ): ?array {

        $stmt = $this->db->prepare(
            "SELECT
                f.*,

                c.name_ar,
                c.name_fr,
                c.name_en

             FROM forms f

             INNER JOIN categories c
                ON c.id = f.category_id

             WHERE f.id = :id
               AND f.status IN ('active', 'draft')

             LIMIT 1"
        );


        $stmt->execute([
            ':id' => $id
        ]);


        $form = $stmt->fetch();

        return $form ?: null;
    }


    public function getRelated(
        int $formId,
        int $categoryId,
        int $limit = 4
    ): array {

        $limit = max(1, min($limit, 10));


        $stmt = $this->db->prepare(
            "SELECT
                f.*,

                c.name_ar,
                c.name_fr,
                c.name_en

             FROM forms f

             INNER JOIN categories c
                ON c.id = f.category_id

             WHERE f.category_id = :category_id
               AND f.id != :form_id
               AND f.status = 'active'

             ORDER BY
                f.featured DESC,
                f.downloads DESC,
                f.created_at DESC

             LIMIT {$limit}"
        );


        $stmt->execute([
            ':category_id' =>
                $categoryId,

            ':form_id' =>
                $formId
        ]);


        return $stmt->fetchAll();
    }


    public function incrementViews(
        int $id
    ): void {

        $stmt = $this->db->prepare(
            "UPDATE forms
             SET views = views + 1
             WHERE id = :id"
        );


        $stmt->execute([
            ':id' => $id
        ]);
    }


    public function incrementDownloads(
        int $id
    ): void {

        $stmt = $this->db->prepare(
            "UPDATE forms
             SET downloads = downloads + 1
             WHERE id = :id"
        );


        $stmt->execute([
            ':id' => $id
        ]);
    }
}
