-- The Quiet Storm : mémoire des comptes supprimés (message « Ce compte a été supprimé » à la connexion).
-- FACULTATIF : la table est créée automatiquement au premier usage. Ce script sert si vous préférez la créer à la main.
-- On ne stocke que l'empreinte SHA-256 de l'e-mail, jamais l'adresse en clair.
USE thequietstorm;

CREATE TABLE IF NOT EXISTS compte_supprime (
  email_hash  CHAR(64) NOT NULL PRIMARY KEY,
  supprime_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
