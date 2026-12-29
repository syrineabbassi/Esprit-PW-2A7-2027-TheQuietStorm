-- Données de démonstration du module Sponsor (facultatif, relançable).
-- À importer après sql/installation_test.sql. Rattachées au premier administrateur.
SET NAMES utf8mb4;
USE quietstorm_9918;
SET @admin = (SELECT id_user FROM user WHERE role = 'admin' ORDER BY id_user LIMIT 1);

INSERT INTO sponsor (nom, description, site_web, id_user)
SELECT 'Fondation Équilibre', 'Fondation fictive qui finance des ateliers de gestion du stress et de soutien psychologique.', 'https://example.org/equilibre', @admin FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM sponsor WHERE nom = 'Fondation Équilibre');
INSERT INTO sponsor (nom, description, site_web, id_user)
SELECT 'Association Respire', 'Association fictive pour la méditation, la respiration et la prévention de l’épuisement.', 'https://example.org/respire', @admin FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM sponsor WHERE nom = 'Association Respire');
INSERT INTO sponsor (nom, description, site_web, id_user)
SELECT 'Café Solidaire Parenthèse', 'Café fictif qui accueille des groupes de parole et des rencontres bienveillantes.', NULL, @admin FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM sponsor WHERE nom = 'Café Solidaire Parenthèse');
INSERT INTO evenement (titre, type_evenement, description, date_evenement, lieu, places, budget, statut, id_sponsor, id_user)
SELECT 'Atelier anti-stress', 'atelier', 'Techniques simples de respiration et de relaxation pour apaiser la pression du quotidien.', TIMESTAMP(CURDATE() + INTERVAL 10 DAY, '18:00:00'), 'Salle Sérénité, Tunis', 20, 1500, 'valide', id_sponsor, @admin
FROM sponsor WHERE nom = 'Fondation Équilibre' AND NOT EXISTS (SELECT 1 FROM evenement WHERE titre = 'Atelier anti-stress');
INSERT INTO evenement (titre, type_evenement, description, date_evenement, lieu, places, budget, statut, id_sponsor, id_user)
SELECT 'Conférence : parler de santé mentale', 'conference', 'Des professionnels expliquent comment reconnaître les signes de mal-être et où trouver de l’aide.', TIMESTAMP(CURDATE() + INTERVAL 17 DAY, '17:30:00'), 'Amphithéâtre principal', 80, 4000, 'valide', id_sponsor, @admin
FROM sponsor WHERE nom = 'Fondation Équilibre' AND NOT EXISTS (SELECT 1 FROM evenement WHERE titre = 'Conférence : parler de santé mentale');
INSERT INTO evenement (titre, type_evenement, description, date_evenement, lieu, places, budget, statut, id_sponsor, id_user)
SELECT 'Webinaire : mieux dormir', 'webinaire', 'Comprendre le lien entre sommeil et santé mentale, avec des habitudes faciles à adopter.', TIMESTAMP(CURDATE() + INTERVAL 8 DAY, '20:00:00'), 'En ligne', 150, 500, 'valide', id_sponsor, @admin
FROM sponsor WHERE nom = 'Association Respire' AND NOT EXISTS (SELECT 1 FROM evenement WHERE titre = 'Webinaire : mieux dormir');
INSERT INTO evenement (titre, type_evenement, description, date_evenement, lieu, places, budget, statut, id_sponsor, id_user)
SELECT 'Marche solidaire pour le bien-être', 'marche_solidaire', 'Une marche douce en groupe pour s’aérer et soutenir les associations de santé mentale.', TIMESTAMP(CURDATE() + INTERVAL 24 DAY, '09:30:00'), 'Parc du Belvédère, Tunis', 60, 800, 'valide', id_sponsor, @admin
FROM sponsor WHERE nom = 'Association Respire' AND NOT EXISTS (SELECT 1 FROM evenement WHERE titre = 'Marche solidaire pour le bien-être');
INSERT INTO evenement (titre, type_evenement, description, date_evenement, lieu, places, budget, statut, id_sponsor, id_user)
SELECT 'Groupe de parole : se sentir moins seul', 'groupe_parole', 'Un cercle d’échange bienveillant, animé par une personne formée, sans jugement.', TIMESTAMP(CURDATE() + INTERVAL 12 DAY, '19:00:00'), 'Café Solidaire Parenthèse', 12, 300, 'en_attente', id_sponsor, @admin
FROM sponsor WHERE nom = 'Café Solidaire Parenthèse' AND NOT EXISTS (SELECT 1 FROM evenement WHERE titre = 'Groupe de parole : se sentir moins seul');
