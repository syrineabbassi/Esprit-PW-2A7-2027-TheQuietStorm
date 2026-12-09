-- The Quiet Storm : normalisation des statuts de compte et motif de refus.
-- À exécuter une seule fois dans phpMyAdmin sur la base thequietstorm.
USE thequietstorm;

-- S'assurer que la colonne du motif existe.
SET @has_motif = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='user' AND COLUMN_NAME='motif_refus');
SET @q = IF(@has_motif=0, 'ALTER TABLE `user` ADD COLUMN `motif_refus` VARCHAR(255) NULL', 'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Passer temporairement en texte pour convertir d'anciennes valeurs sans erreur ENUM.
ALTER TABLE `user` MODIFY `statut` VARCHAR(30) NOT NULL DEFAULT 'actif';
UPDATE `user` SET `statut` = CASE LOWER(TRIM(`statut`))
  WHEN 'active' THEN 'actif'
  WHEN 'blocked' THEN 'bloque'
  WHEN 'bloqué' THEN 'bloque'
  WHEN 'pending' THEN 'en_attente'
  WHEN 'en attente' THEN 'en_attente'
  WHEN 'disabled' THEN 'desactive'
  WHEN 'désactivé' THEN 'desactive'
  WHEN 'rejected' THEN 'refuse'
  WHEN 'refusé' THEN 'refuse'
  ELSE LOWER(TRIM(`statut`)) END;
UPDATE `user` SET `statut`='actif' WHERE `statut` NOT IN ('actif','bloque','en_attente','desactive','refuse') OR `statut` IS NULL OR `statut`='';
ALTER TABLE `user` MODIFY `statut` ENUM('actif','bloque','en_attente','desactive','refuse') NOT NULL DEFAULT 'actif';

SELECT `statut`, COUNT(*) AS nombre FROM `user` GROUP BY `statut` ORDER BY `statut`;
