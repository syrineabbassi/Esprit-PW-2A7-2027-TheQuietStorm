USE thequietstormforum;
INSERT INTO forum_post (id_user, titre, contenu, categorie, cree_le) VALUES
 (2, 'Je dors mal depuis des semaines', 'Bonjour, je n''arrive plus à dormir correctement et la fatigue s''accumule.\nAvez-vous des conseils qui ont marché pour vous ?', 'sommeil', NOW() - INTERVAL 2 DAY),
 (3, 'Une petite victoire aujourd''hui', 'J''ai tenu 10 jours sans fumer. Merci à celles et ceux qui m''ont soutenu ici.', 'addiction', NOW() - INTERVAL 1 DAY),
 (4, 'Crises d''angoisse au travail', 'Depuis quelque temps, je ressens une boule au ventre avant chaque réunion. Comment gérez-vous cela ?', 'anxiete', NOW() - INTERVAL 5 HOUR);
INSERT INTO forum_reply (id_post, id_user, contenu, cree_le)
 SELECT MIN(id_post), 3, 'Courage, ça va passer. La routine du soir m''a beaucoup aidé (pas d''écran après 22h).', NOW() - INTERVAL 40 HOUR FROM forum_post WHERE titre LIKE 'Je dors mal%';
INSERT INTO forum_reply (id_post, id_user, contenu, cree_le)
 SELECT MIN(id_post), 5, 'Si cela dure plus de trois semaines, n''hésitez pas à consulter : un suivi simple peut beaucoup aider.', NOW() - INTERVAL 30 HOUR FROM forum_post WHERE titre LIKE 'Je dors mal%';
INSERT INTO forum_reply (id_post, id_user, contenu, cree_le)
 SELECT MIN(id_post), 2, 'Bravo, 10 jours c''est énorme !', NOW() - INTERVAL 20 HOUR FROM forum_post WHERE titre LIKE 'Une petite victoire%';
INSERT IGNORE INTO forum_soutien (id_post, id_user, cree_le)
 SELECT id_post, 3, NOW() - INTERVAL 38 HOUR FROM forum_post WHERE titre LIKE 'Je dors mal%';
INSERT IGNORE INTO forum_soutien (id_post, id_user, cree_le)
 SELECT id_post, 2, NOW() - INTERVAL 20 HOUR FROM forum_post WHERE titre LIKE 'Une petite victoire%';
