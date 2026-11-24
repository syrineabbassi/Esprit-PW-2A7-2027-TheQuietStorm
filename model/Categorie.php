<?php
/**
 * model/Categorie.php : module 5 Minutes Safe Space (Sirine).
 * Table categorie (id_categorie, nom_categorie, description, icone).
 */
require_once __DIR__ . '/../config/database.php';

class Categorie
{
    private static function db(): PDO
    {
        return Database::getConnexion();
    }

    /** Toutes les catégories, avec le nombre d'exercices de chacune. */
    public static function all(): array
    {
        return self::db()->query(
            'SELECT c.*, COUNT(e.id_exercice) AS nb_exercices
             FROM categorie c
             LEFT JOIN exercice e ON e.id_categorie = c.id_categorie
             GROUP BY c.id_categorie
             ORDER BY c.nom_categorie'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = self::db()->prepare('SELECT * FROM categorie WHERE id_categorie = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Le nom existe-t-il déjà ? ($exceptId pour ignorer la catégorie en cours de modification) */
    public static function nameExists(string $nom, int $exceptId = 0): bool
    {
        $st = self::db()->prepare('SELECT COUNT(*) FROM categorie WHERE nom_categorie = ? AND id_categorie <> ?');
        $st->execute([$nom, $exceptId]);
        return (int) $st->fetchColumn() > 0;
    }

    public static function create(array $d): int
    {
        $st = self::db()->prepare(
            'INSERT INTO categorie (nom_categorie, description, icone) VALUES (?, ?, ?)'
        );
        $st->execute([$d['nom_categorie'], $d['description'], $d['icone']]);
        return (int) self::db()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $st = self::db()->prepare(
            'UPDATE categorie SET nom_categorie = ?, description = ?, icone = ? WHERE id_categorie = ?'
        );
        $st->execute([$d['nom_categorie'], $d['description'], $d['icone'], $id]);
    }

    /** Supprime la catégorie (ses exercices sont supprimés par ON DELETE CASCADE). */
    public static function delete(int $id): void
    {
        $st = self::db()->prepare('DELETE FROM categorie WHERE id_categorie = ?');
        $st->execute([$id]);
    }
}
