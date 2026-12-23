
<?php

class ActiviteCatalogue
{
    public static function identifierProfil($objectif)
    {
        $objectif = mb_strtolower($objectif, 'UTF-8');

        if (preg_match('/réseaux|reseaux|écran|ecran|téléphone|telephone|scroll|numérique|numerique/u', $objectif)) {
            return 'numerique_v1';
        }

        if (preg_match('/sommeil|dormir|coucher|nuit/u', $objectif)) {
            return 'sommeil_v1';
        }

        if (preg_match('/stress|anxiété|anxiete|angoisse|pression/u', $objectif)) {
            return 'stress_v1';
        }

        if (preg_match('/sport|bouger|activité physique|activite physique|mouvement|marcher/u', $objectif)) {
            return 'sport_v1';
        }

        return 'general_v1';
    }

    private static function activite(
        $id, $titre, $duree, $description, $image
    ) {
        return compact(
            'id',
            'titre',
            'duree',
            'description',
            'image'
        );
    }

    public static function recommander($objectif, $profil = null)
    {
        $objectif = mb_strtolower($objectif, 'UTF-8');

        $numerique = $profil === 'numerique_v1'
            || ($profil === null && preg_match(
                '/réseaux|reseaux|écran|ecran|téléphone|telephone|scroll|numérique|numerique/u',
                $objectif
            ));

        // PARCOURS SPORT

        if ($profil === 'sport_v1') {
            return [
                1 => [
                    self::activite(
                        'mobilite',
                        'Mobilité douce',
                        5,
                        'Effectuez quelques mouvements doux selon vos capacités.',
                        'relaxation.jpg'
                    ),
                    self::activite(
                        'marche',
                        'Marche active',
                        20,
                        'Profitez d’une promenade à votre rythme.',
                        'marche.jpg'
                    ),
                    self::activite(
                        'plan_mouvement',
                        'Planifier mes activités',
                        10,
                        'Organisez vos prochains moments d’activité physique.',
                        'ecriture.jpg'
                    )
                ],

                2 => [
                    self::activite(
                        'etirements',
                        'Étirements doux',
                        5,
                        'Prenez un moment pour bouger doucement, sans forcer.',
                        'relaxation.jpg'
                    ),
                    self::activite(
                        'ecriture',
                        'Journal du mouvement',
                        10,
                        'Notez vos impressions et vos accomplissements.',
                        'ecriture.jpg'
                    ),
                    self::activite(
                        'recuperation',
                        'Moment de récupération',
                        10,
                        'Accordez-vous un moment de repos.',
                        'lecture.jpg'
                    )
                ]
            ];
        }

        // PARCOURS STRESS

        if ($profil === 'stress_v1') {
            return [
                1 => [
                    self::activite(
                        'relaxation',
                        'Pause relaxation',
                        5,
                        'Respirez naturellement dans un endroit calme.',
                        'relaxation.jpg'
                    ),
                    self::activite(
                        'marche',
                        'Promenade apaisante',
                        15,
                        'Prenez le temps d’observer votre environnement.',
                        'marche.jpg'
                    ),
                    self::activite(
                        'ecriture',
                        'Libérer mes pensées',
                        10,
                        'Écrivez librement ce que vous ressentez.',
                        'ecriture.jpg'
                    )
                ],

                2 => [
                    self::activite(
                        'peinture',
                        'Expression créative',
                        20,
                        'Exprimez vos émotions à travers les couleurs.',
                        'peinture.jpg'
                    ),
                    self::activite(
                        'lecture',
                        'Lecture apaisante',
                        15,
                        'Lisez quelques pages dans un endroit tranquille.',
                        'lecture.jpg'
                    ),
                    self::activite(
                        'pause',
                        'Moment pour soi',
                        15,
                        'Accordez-vous une pause sans obligation.',
                        'pause-numerique.jpg'
                    )
                ]
            ];
        }

        // PARCOURS SOMMEIL

        if ($profil === 'sommeil_v1') {
            return [
                1 => [
                    self::activite(
                        'pause',
                        'Pause écran du soir',
                        30,
                        'Éloignez les écrans pendant un moment avant le coucher.',
                        'pause-numerique.jpg'
                    ),
                    self::activite(
                        'lecture',
                        'Lecture du soir',
                        15,
                        'Choisissez une lecture calme.',
                        'lecture.jpg'
                    ),
                    self::activite(
                        'relaxation',
                        'Relaxation du soir',
                        5,
                        'Prenez un moment de détente sans forcer.',
                        'relaxation.jpg'
                    )
                ],

                2 => [
                    self::activite(
                        'ecriture',
                        'Journal du sommeil',
                        10,
                        'Notez vos habitudes et vos impressions.',
                        'ecriture.jpg'
                    ),
                    self::activite(
                        'marche',
                        'Promenade en journée',
                        20,
                        'Profitez d’un moment à l’extérieur.',
                        'marche.jpg'
                    ),
                    self::activite(
                        'routine',
                        'Ma routine du soir',
                        10,
                        'Préparez votre environnement pour la nuit.',
                        'relaxation.jpg'
                    )
                ]
            ];
        }

        // PARCOURS NUMERIQUE ET GENERAL
        // Conservation des anciens parcours

        return [
            1 => [
                self::activite(
                    'pause',
                    $numerique ? 'Pause numérique' : 'Pause personnelle',
                    30,
                    $numerique
                        ? 'Passez 30 minutes sans consulter les réseaux sociaux.'
                        : 'Accordez-vous un moment pour observer vos habitudes.',
                    'pause-numerique.jpg'
                ),
                self::activite(
                    'lecture',
                    'Lecture',
                    15,
                    'Prenez un moment pour lire un livre que vous aimez.',
                    'lecture.jpg'
                ),
                self::activite(
                    'marche',
                    'Marche en nature',
                    20,
                    'Profitez d’une promenade et de votre environnement.',
                    'marche.jpg'
                )
            ],

            2 => [
                self::activite(
                    'ecriture',
                    'Journal des émotions',
                    10,
                    'Notez vos émotions et identifiez les situations qui influencent vos habitudes.',
                    'ecriture.jpg'
                ),
                self::activite(
                    'peinture',
                    'Peinture créative',
                    20,
                    'Exprimez vos émotions à travers les formes et les couleurs.',
                    'peinture.jpg'
                ),
                self::activite(
                    'relaxation',
                    'Relaxation',
                    5,
                    'Prenez une pause et respirez naturellement, sans forcer.',
                    'relaxation.jpg'
                )
            ]
        ];
    }
}