-- TheQuietStorm: migration idempotente pour les anciennes bases.
USE thequietstorm;

SET @has = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='user' AND COLUMN_NAME='motif_refus');
SET @q = IF(@has=0, 'ALTER TABLE `user` ADD COLUMN `motif_refus` VARCHAR(255) NULL', 'SELECT ''user.motif_refus deja present''');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

SET @has = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='password_reset' AND COLUMN_NAME='origine');
SET @q = IF(@has=0, 'ALTER TABLE `password_reset` ADD COLUMN `origine` ENUM(''user'',''admin'') NOT NULL DEFAULT ''user''', 'SELECT ''password_reset.origine deja present''');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

ALTER TABLE `user` MODIFY `statut` ENUM('actif','bloque','en_attente','desactive','refuse') NOT NULL DEFAULT 'actif';

SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA=DATABASE()
AND ((TABLE_NAME='user' AND COLUMN_NAME IN ('statut','motif_refus'))
  OR (TABLE_NAME='password_reset' AND COLUMN_NAME='origine'));
