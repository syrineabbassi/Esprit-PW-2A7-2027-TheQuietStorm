<?php
/** Règle simple : une question de réflexion dépend du type de l'image choisie. */
final class QuestionMeteo
{
    public static function pour(string $code): string
    {
        return match ($code) {
            "ensoleille"
                => "Quel petit moment aimeriez-vous garder de cette journée ?",
            "nuageux"
                => "Quel moment calme aimeriez-vous décrire aujourd’hui ?",
            "pluvieux"
                => "Que souhaitez-vous déposer dans votre note aujourd’hui ?",
            "orageux"
                => "Quelle chose aimeriez-vous clarifier dans votre note ?",
            "brumeux" => "Quel mot vous aiderait à décrire cette journée ?",
            default => "Que souhaitez-vous retenir de cette journée ?"
        };
    }
}
