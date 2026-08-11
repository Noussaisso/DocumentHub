<?php

declare(strict_types=1);
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }


    /**
     * Find user by ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT
                id,
                name,
                email,
                role,
                language,
                created_at
             FROM users
             WHERE id = :id
             LIMIT 1"
        );

        $stmt->execute([
            ':id' => $id
        ]);

        $user = $stmt->fetch();

        return $user ?: null;
    }


    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT
                id,
                name,
                email,
                password,
                role,
                language,
                created_at
             FROM users
             WHERE email = :email
             LIMIT 1"
        );

        $stmt->execute([
            ':email' => strtolower(trim($email))
        ]);

        $user = $stmt->fetch();

        return $user ?: null;
    }


    /**
     * Check if email already exists
     */
    public function emailExists(
        string $email
    ): bool {

        $stmt = $this->db->prepare(
            "SELECT id
             FROM users
             WHERE email = :email
             LIMIT 1"
        );

        $stmt->execute([
            ':email' =>
                strtolower(trim($email))
        ]);

        return (bool)$stmt->fetchColumn();
    }


    /**
     * Create new user
     */
    public function create(
        string $name,
        string $email,
        string $password,
        string $language = 'ar',
        string $role = 'user'
    ): int {

        $passwordHash =
            password_hash(
                $password,
                PASSWORD_DEFAULT
            );

        $stmt = $this->db->prepare(
            "INSERT INTO users
            (
                name,
                email,
                password,
                role,
                language
            )
            VALUES
            (
                :name,
                :email,
                :password,
                :role,
                :language
            )"
        );

        $stmt->execute([
            ':name' =>
                trim($name),

            ':email' =>
                strtolower(trim($email)),

            ':password' =>
                $passwordHash,

            ':role' =>
                $role,

            ':language' =>
                $language
        ]);

        return (int)$this->db->lastInsertId();
    }


    /**
     * Authenticate user
     */
    public function authenticate(
        string $email,
        string $password
    ): ?array {

        $user =
            $this->findByEmail($email);

        if (!$user) {
            return null;
        }


        if (
            !password_verify(
                $password,
                $user['password']
            )
        ) {
            return null;
        }


        /*
         * Upgrade the password hash automatically
         * if PHP's default algorithm changes.
         */
        if (
            password_needs_rehash(
                $user['password'],
                PASSWORD_DEFAULT
            )
        ) {

            $newHash =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

            $stmt = $this->db->prepare(
                "UPDATE users
                 SET password = :password
                 WHERE id = :id"
            );

            $stmt->execute([
                ':password' =>
                    $newHash,

                ':id' =>
                    (int)$user['id']
            ]);
        }


        unset(
            $user['password']
        );

        return $user;
    }


    /**
     * Update preferred language
     */
    public function updateLanguage(
        int $userId,
        string $language
    ): bool {

        $allowed = [
            'ar',
            'fr',
            'en'
        ];

        if (
            !in_array(
                $language,
                $allowed,
                true
            )
        ) {
            return false;
        }


        $stmt = $this->db->prepare(
            "UPDATE users
             SET language = :language
             WHERE id = :id"
        );

        return $stmt->execute([
            ':language' =>
                $language,

            ':id' =>
                $userId
        ]);
    }


    /**
     * Change user role
     */
    public function updateRole(
        int $userId,
        string $role
    ): bool {

        $allowed = [
            'user',
            'admin'
        ];

        if (
            !in_array(
                $role,
                $allowed,
                true
            )
        ) {
            return false;
        }


        $stmt = $this->db->prepare(
            "UPDATE users
             SET role = :role
             WHERE id = :id"
        );

        return $stmt->execute([
            ':role' =>
                $role,

            ':id' =>
                $userId
        ]);
    }


    /**
     * Get all users
     */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            "SELECT
                id,
                name,
                email,
                role,
                language,
                created_at
             FROM users
             ORDER BY created_at DESC"
        );

        return $stmt->fetchAll();
    }


    /**
     * Count users
     */
    public function count(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*)
             FROM users"
        );

        return (int)$stmt->fetchColumn();
    }
}

