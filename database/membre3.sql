USE quiet_storm;

-- TABLE PASSWORD_RESET

CREATE TABLE IF NOT EXISTS password_reset (
    id_reset INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    date_demande DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_expiration DATETIME NOT NULL,
    utilise TINYINT(1) DEFAULT 0,

    INDEX idx_reset_user_date (id_user, date_demande),

    FOREIGN KEY (id_user)
        REFERENCES user(id_user)
        ON DELETE CASCADE
) ENGINE=InnoDB;


-- TABLE PROGRESSION

CREATE TABLE IF NOT EXISTS progression (
    id_progression INT AUTO_INCREMENT PRIMARY KEY,
    date_debut DATE NOT NULL,
    objectif_personnel TEXT NOT NULL,

    date_mise_a_jour DATETIME
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    id_user INT NOT NULL,

    FOREIGN KEY (id_user)
        REFERENCES user(id_user)
        ON DELETE CASCADE
) ENGINE=InnoDB;


-- TABLE SUIVI

CREATE TABLE IF NOT EXISTS suivi (
    id_suivi INT AUTO_INCREMENT PRIMARY KEY,
    date_activite DATE NOT NULL,
    type_activite VARCHAR(100) NOT NULL,
    description TEXT,
    ressenti VARCHAR(255),
    id_progression INT NOT NULL,

    FOREIGN KEY (id_progression)
        REFERENCES progression(id_progression)
        ON DELETE CASCADE
) ENGINE=InnoDB;