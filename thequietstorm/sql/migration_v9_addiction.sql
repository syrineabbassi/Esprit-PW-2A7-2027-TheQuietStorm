-- Membre 3 / Invisible Cycle (commit source 69f5c6e).
-- Sélectionner la base commune avant d'exécuter ce fichier (ne détruit aucune table).
SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS progression (
    id_progression INT AUTO_INCREMENT PRIMARY KEY,
    date_debut DATE NOT NULL,
    objectif_personnel TEXT NOT NULL,
    date_mise_a_jour DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    id_user INT NOT NULL,
    carte_recompense TINYINT UNSIGNED DEFAULT NULL,
    date_recompense DATETIME DEFAULT NULL,
    profil_parcours VARCHAR(30) DEFAULT NULL,
    CONSTRAINT fk_progression_user FOREIGN KEY (id_user)
        REFERENCES user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS suivi (
    id_suivi INT AUTO_INCREMENT PRIMARY KEY,
    date_activite DATE NOT NULL,
    type_activite VARCHAR(100) NOT NULL,
    description TEXT,
    ressenti VARCHAR(255),
    id_progression INT NOT NULL,
    CONSTRAINT fk_suivi_progression FOREIGN KEY (id_progression)
        REFERENCES progression(id_progression) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Compatibilité avec les précédentes versions du module (MariaDB/XAMPP).
ALTER TABLE progression
    ADD COLUMN IF NOT EXISTS carte_recompense TINYINT UNSIGNED DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS date_recompense DATETIME DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS profil_parcours VARCHAR(30) DEFAULT NULL;
