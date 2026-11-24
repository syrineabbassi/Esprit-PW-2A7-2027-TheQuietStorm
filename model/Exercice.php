<?php
/**
 * model/Exercice.php : module 5 Minutes Safe Space (Sirine).
 * Table exercice (id_exercice, nom_exercice, description, duree, instructions,
 *                 image, niveau, id_categorie -> categorie).
 */
require_once __DIR__ . '/../config/database.php';

class Exercice
{
    public const NIVEAUX = [
        'debutant'      => 'Débutant',
        'intermediaire' => 'Intermédiaire',
        'avance'        => 'Avancé',
    ];

    private static function db(): PDO
    {
        return Database::getConnexion();
    }

    /**
     * Recherche avec filtres (utilisée par le front ET le back) :
     *   $f['q'] texte, $f['categorie'] id, $f['niveau'], $f['duree_max'] minutes, $f['tri']
     */
    public static function search(array $f = []): array
    {
        $sql = 'SELECT e.*, c.nom_categorie, c.icone
                FROM exercice e
                JOIN categorie c ON c.id_categorie = e.id_categorie
                WHERE 1=1';
        $p = [];

        if (!empty($f['q'])) {
            $sql .= ' AND (e.nom_exercice LIKE ? OR e.description LIKE ?)';
            $p[] = '%' . $f['q'] . '%';
            $p[] = '%' . $f['q'] . '%';
        }
        if (!empty($f['categorie'])) {
            $sql .= ' AND e.id_categorie = ?';
            $p[] = (int) $f['categorie'];
        }
        if (!empty($f['niveau']) && isset(self::NIVEAUX[$f['niveau']])) {
            $sql .= ' AND e.niveau = ?';
            $p[] = $f['niveau'];
        }
        if (!empty($f['duree_max'])) {
            $sql .= ' AND e.duree <= ?';
            $p[] = (int) $f['duree_max'];
        }

        // Tri : uniquement parmi une liste fixe (jamais une valeur brute dans le SQL)
        $tris = [
            'nom'   => 'e.nom_exercice ASC',
            'duree' => 'e.duree ASC',
            'recent'=> 'e.id_exercice DESC',
        ];
        $sql .= ' ORDER BY ' . ($tris[$f['tri'] ?? ''] ?? 'c.nom_categorie ASC, e.duree ASC');

        $st = self::db()->prepare($sql);
        $st->execute($p);
        return $st->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = self::db()->prepare(
            'SELECT e.*, c.nom_categorie, c.icone
             FROM exercice e JOIN categorie c ON c.id_categorie = e.id_categorie
             WHERE e.id_exercice = ?'
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function count(): int
    {
        return (int) self::db()->query('SELECT COUNT(*) FROM exercice')->fetchColumn();
    }

    public static function create(array $d): int
    {
        $st = self::db()->prepare(
            'INSERT INTO exercice (nom_exercice, description, duree, instructions, image, niveau, id_categorie)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $st->execute([
            $d['nom_exercice'], $d['description'], $d['duree'], $d['instructions'],
            $d['image'], $d['niveau'], $d['id_categorie'],
        ]);
        return (int) self::db()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $st = self::db()->prepare(
            'UPDATE exercice SET nom_exercice = ?, description = ?, duree = ?, instructions = ?,
                                 image = ?, niveau = ?, id_categorie = ?
             WHERE id_exercice = ?'
        );
        $st->execute([
            $d['nom_exercice'], $d['description'], $d['duree'], $d['instructions'],
            $d['image'], $d['niveau'], $d['id_categorie'], $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $st = self::db()->prepare('DELETE FROM exercice WHERE id_exercice = ?');
        $st->execute([$id]);
    }

    /** Statistiques par catégorie (page back). */
    public static function statsParCategorie(): array
    {
        return self::db()->query(
            'SELECT c.nom_categorie, COUNT(e.id_exercice) AS nb, COALESCE(ROUND(AVG(e.duree),1),0) AS duree_moy
             FROM categorie c LEFT JOIN exercice e ON e.id_categorie = c.id_categorie
             GROUP BY c.id_categorie ORDER BY nb DESC'
        )->fetchAll();
    }
}
