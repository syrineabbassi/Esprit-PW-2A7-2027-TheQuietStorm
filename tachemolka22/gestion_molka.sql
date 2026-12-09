CREATE DATABASE IF NOT EXISTS molka_task_style;
USE molka_task_style;

DROP TABLE IF EXISTS utilisateur;

CREATE TABLE utilisateur (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    pseudo VARCHAR(100) DEFAULT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telephone VARCHAR(30) DEFAULT NULL,
    date_naissance DATE DEFAULT NULL,
    sexe ENUM('homme', 'femme') DEFAULT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    role ENUM('utilisateur', 'medecin', 'admin') NOT NULL DEFAULT 'utilisateur'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO utilisateur (nom, prenom, pseudo, email, password, telephone, sexe, role)
VALUES ('Exemple', 'Molka', 'molka', 'molka@example.test',
        '$2y$12$GzijpFoUa9yVN7dsDGjo2unicW1NYmpsVbHEnBu9ucr8QYsz4Etbu',
        '00000000', 'femme', 'utilisateur');
-- Mot de passe de démonstration du profil : demo1234
