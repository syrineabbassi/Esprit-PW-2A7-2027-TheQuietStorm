<?php
require_once __DIR__ . '/../config.php';
class User {
    private $database;
    public function __construct() {
        $this->database = (new Database())->getConnection();
    }
    public function findById(int $id): ?array {
        $query = $this->database->prepare('SELECT * FROM user WHERE id_user = ?');
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }
    public function findByEmail(string $email): ?array {
        $query = $this->database->prepare('SELECT * FROM user WHERE email = ?');
        $query->execute([$email]);
        return $query->fetch() ?: null;
    }
}
