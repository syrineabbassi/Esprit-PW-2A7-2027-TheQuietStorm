USE thequietstorm;

CREATE TABLE IF NOT EXISTS rendez_vous (
  id_rdv INT AUTO_INCREMENT PRIMARY KEY,
  id_patient INT NOT NULL,
  id_medecin INT NULL,
  specialite VARCHAR(100) NOT NULL,
  motif TEXT NOT NULL,
  date_heure DATETIME NOT NULL,
  deja_consulte ENUM('oui','non') DEFAULT NULL,
  prend_medicaments ENUM('oui','non') DEFAULT NULL,
  niveau_stress TINYINT UNSIGNED DEFAULT NULL,
  statut ENUM('en_attente','confirme','refuse','reporte','annule') NOT NULL DEFAULT 'en_attente',
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_modification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_rdv_patient (id_patient),
  INDEX idx_rdv_medecin_date (id_medecin,date_heure),
  INDEX idx_rdv_statut (statut),
  CONSTRAINT fk_rdv_patient FOREIGN KEY (id_patient) REFERENCES user(id_user) ON DELETE CASCADE,
  CONSTRAINT fk_rdv_medecin FOREIGN KEY (id_medecin) REFERENCES user(id_user) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS consultation (
  id_consultation INT AUTO_INCREMENT PRIMARY KEY,
  id_rdv INT NOT NULL UNIQUE,
  presence ENUM('present','absent','annule') NOT NULL,
  diagnostic TEXT NOT NULL,
  traitement TEXT DEFAULT NULL,
  prochain_rdv DATETIME DEFAULT NULL,
  urgence ENUM('stable','surveiller','urgent') NOT NULL DEFAULT 'stable',
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_modification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_consultation_rdv FOREIGN KEY (id_rdv) REFERENCES rendez_vous(id_rdv) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
