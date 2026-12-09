
<?php

class ActiviteCatalogue
{
    public static function recommander($objectif)
    {
        $objectif = mb_strtolower($objectif, 'UTF-8');

        $numerique = preg_match(
            '/réseaux|reseaux|écran|ecran|téléphone|telephone|scroll|numérique|numerique/u',
            $objectif
        );

        $chapitre1 = [

            [
                'id' => 'pause',
                'titre' => $numerique
                    ? 'Pause numérique'
                    : 'Pause personnelle',
                'duree' => 30,
                'description' => $numerique
                    ? 'Passez 30 minutes sans consulter les réseaux sociaux.'
                    : 'Accordez-vous un moment pour observer vos habitudes.',
                'image' => 'pause-numerique.jpg'
            ],

            [
                'id' => 'lecture',
                'titre' => 'Lecture',
                'duree' => 15,
                'description' => 'Prenez un moment pour lire un livre que vous aimez.',
                'image' => 'lecture.jpg'
            ],

            [
                'id' => 'marche',
                'titre' => 'Marche en nature',
                'duree' => 20,
                'description' => 'Profitez d’une promenade et de votre environnement.',
                'image' => 'marche.jpg'
            ]

        ];

        $chapitre2 = [

            [
                'id' => 'ecriture',
                'titre' => 'Journal des émotions',
                'duree' => 10,
                'description' => 'Notez vos émotions et identifiez les situations qui influencent vos habitudes.',
                'image' => 'ecriture.jpg'
            ],

            [
                'id' => 'peinture',
                'titre' => 'Peinture créative',
                'duree' => 20,
                'description' => 'Exprimez vos émotions à travers les formes et les couleurs.',
                'image' => 'peinture.jpg'
            ],

            [
                'id' => 'relaxation',
                'titre' => 'Relaxation',
                'duree' => 5,
                'description' => 'Prenez une pause et respirez naturellement, sans forcer.',
                'image' => 'relaxation.jpg'
            ]

        ];

        return [
            1 => $chapitre1,
            2 => $chapitre2
        ];
    }
}
