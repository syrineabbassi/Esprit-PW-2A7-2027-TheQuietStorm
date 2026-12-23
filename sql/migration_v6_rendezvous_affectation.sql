USE thequietstorm;

-- Le patient choisit une spécialité, l'administrateur affecte le médecin ensuite.
ALTER TABLE rendez_vous MODIFY id_medecin INT NULL;
