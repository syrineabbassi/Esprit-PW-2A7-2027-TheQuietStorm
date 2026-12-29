USE quietstorm_9918;
CREATE TABLE IF NOT EXISTS inscription (
    id_inscription INT AUTO_INCREMENT PRIMARY KEY,
    id_evenement INT NOT NULL,
    id_user INT NOT NULL,
    statut ENUM('confirme','attente') NOT NULL,
    cree_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_inscription (id_evenement, id_user),
    FOREIGN KEY(id_evenement) REFERENCES evenement(id_evenement) ON DELETE CASCADE,
    FOREIGN KEY(id_user) REFERENCES user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
