<?php
final class QuestionMeteo
{
    public static function pour(string $sentiment, string $description): string
    {
        if (str_ends_with($description, '?')) {
            return $description;
        }
        return match (mb_strtolower(trim($sentiment), 'UTF-8')) {
            'calme' => 'Quel moment calme aimeriez-vous décrire aujourd’hui ?',
            'joyeux', 'joie', 'heureux' => 'Quel moment vous a donné le sourire aujourd’hui ?',
            'triste', 'tristesse' => 'Qu’aimeriez-vous exprimer à propos de cette tristesse ?',
            'stressé', 'stress' => 'Qu’est-ce qui vous aiderait à relâcher un peu la pression ?',
            'fatigué', 'fatigue' => 'À quel moment avez-vous ressenti le besoin de faire une pause ?',
            default => 'Quel moment de votre journée associez-vous au sentiment « ' . $sentiment . ' » ?'
        };
    }
}
