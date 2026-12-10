-- Module Sponsor : 2 entités liées (sponsor 1 --- N evenement) + une table user pour la connexion.

CREATE TABLE IF NOT EXISTS user (
    id_user      INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(80)  NOT NULL,
    prenom       VARCHAR(80)  NOT NULL,
    email        VARCHAR(190) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role         ENUM('utilisateur','admin') NOT NULL DEFAULT 'utilisateur'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Entité 1 : le sponsor (association, fondation, entreprise engagée pour la santé mentale).
CREATE TABLE IF NOT EXISTS sponsor (
    id_sponsor  INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(80)  NOT NULL UNIQUE,
    description VARCHAR(500) NOT NULL,
    site_web    VARCHAR(190) NULL,
    actif       TINYINT(1)   NOT NULL DEFAULT 1,
    id_user     INT          NOT NULL,            -- propriétaire (celui qui a créé le sponsor)
    CONSTRAINT fk_sponsor_user FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Entité 2 : l'événement financé par un sponsor (un sponsor finance plusieurs événements).
CREATE TABLE IF NOT EXISTS evenement (
    id_evenement   INT AUTO_INCREMENT PRIMARY KEY,
    titre          VARCHAR(100) NOT NULL,
    type_evenement ENUM('atelier','conference','groupe_parole','webinaire','marche_solidaire') NOT NULL,
    description    VARCHAR(500) NOT NULL,
    date_evenement DATETIME     NOT NULL,
    lieu           VARCHAR(120) NOT NULL,
    places         INT          NOT NULL,
    budget         INT          NOT NULL DEFAULT 0,   -- montant financé par le sponsor (en DT)
    statut         ENUM('en_attente','valide','refuse') NOT NULL DEFAULT 'en_attente',
    id_sponsor     INT          NOT NULL,
    id_user        INT          NOT NULL,             -- créateur de l'événement
    CONSTRAINT fk_evenement_sponsor FOREIGN KEY (id_sponsor) REFERENCES sponsor(id_sponsor) ON DELETE RESTRICT,
    CONSTRAINT fk_evenement_user    FOREIGN KEY (id_user)    REFERENCES user(id_user)       ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
