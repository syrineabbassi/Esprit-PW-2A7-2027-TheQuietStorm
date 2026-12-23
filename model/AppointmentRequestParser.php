<?php
/**
 * Compréhension locale des demandes de rendez-vous (français / anglais).
 * Moteur à règles et synonymes : aucune API externe et aucune clé payante.
 */
class AppointmentRequestParser
{
    public function extractAppointmentRequest(string $message): array
    {
        $original = trim(preg_replace('/\s+/u', ' ', $message));
        $text = $this->normalize($original);

        return [
            'specialite' => $this->extractSpecialty($text),
            'date' => $this->extractDate($text),
            'heure' => $this->extractTime($text),
            'motif' => $this->extractMotif($text),
            'besoin_precision' => false,
            'question' => ''
        ];
    }

    private function normalize(string $value): string
    {
        $value = function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
        $value = strtr($value, [
            'à'=>'a','â'=>'a','ä'=>'a','á'=>'a','ã'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
            'î'=>'i','ï'=>'i','í'=>'i','ô'=>'o','ö'=>'o','ó'=>'o','ù'=>'u','û'=>'u','ü'=>'u','ú'=>'u','ç'=>'c'
        ]);
        return preg_replace('/[’\']/u', ' ', $value);
    }

    private function extractSpecialty(string $text): ?string
    {
        if (preg_match('/\b(psychologue|psychologues|psychologist|psychologists|psychology|psychotherapie|therapeute|therapist|psycho|psy)\b/u', $text)) return 'Psychologue';
        if (preg_match('/\b(psychiatre|psychiatres|psychiatrist|psychiatrists|psychiatrie)\b/u', $text)) return 'Psychiatre';
        if (preg_match('/\b(addictologue|addictologues|addictologist|addictology|addictologie|specialiste des addictions|addiction specialist)\b/u', $text)) return 'Addictologue';
        return null;
    }

    private function extractDate(string $text): ?string
    {
        $today = new DateTimeImmutable('today');
        if (preg_match('/\b(apres demain|day after tomorrow)\b/u', $text)) return $today->modify('+2 days')->format('Y-m-d');
        if (preg_match('/\b(demain|tomorrow)\b/u', $text)) return $today->modify('+1 day')->format('Y-m-d');
        if (preg_match('/\b(aujourd hui|today)\b/u', $text)) return $today->format('Y-m-d');
        if (preg_match('/\b(dans|in)\s+(\d{1,2})\s+(jour|jours|day|days)\b/u', $text, $m)) {
            $n = (int)$m[2];
            if ($n > 0 && $n <= 90) return $today->modify('+' . $n . ' days')->format('Y-m-d');
        }
        if (preg_match('/\b(fin de semaine|ce weekend|ce week end|this weekend)\b/u', $text)) {
            return $today->modify('next saturday')->format('Y-m-d');
        }
        if (preg_match('/\b(\d{4})-(\d{1,2})-(\d{1,2})\b/u', $text, $m)) return $this->validDate((int)$m[1], (int)$m[2], (int)$m[3]);
        if (preg_match('/\b(\d{1,2})[\/. -](\d{1,2})[\/. -](\d{4})\b/u', $text, $m)) return $this->validDate((int)$m[3], (int)$m[2], (int)$m[1]);

        $days = [
            'lundi'=>'monday','monday'=>'monday','mardi'=>'tuesday','tuesday'=>'tuesday',
            'mercredi'=>'wednesday','wednesday'=>'wednesday','jeudi'=>'thursday','thursday'=>'thursday',
            'vendredi'=>'friday','friday'=>'friday','samedi'=>'saturday','saturday'=>'saturday',
            'dimanche'=>'sunday','sunday'=>'sunday'
        ];
        foreach ($days as $word => $englishDay) {
            if (preg_match('/\b' . preg_quote($word, '/') . '\b/u', $text)) {
                $candidate = $today->modify('next ' . $englishDay);
                if (strpos($text, 'cette semaine') !== false || strpos($text, 'this week') !== false) {
                    $candidate = $today->modify('this ' . $englishDay);
                    if ($candidate < $today) $candidate = $candidate->modify('+7 days');
                }
                return $candidate->format('Y-m-d');
            }
        }
        return null;
    }

    private function validDate(int $year, int $month, int $day): ?string
    {
        return checkdate($month, $day, $year) ? sprintf('%04d-%02d-%02d', $year, $month, $day) : null;
    }

    private function extractTime(string $text): ?string
    {
        if (preg_match('/\b(?:a|vers|at)?\s*(\d{1,2})\s*h(?:\s*(\d{1,2}))?\b/u', $text, $m)) {
            $hour = (int)$m[1]; $minute = isset($m[2]) && $m[2] !== '' ? (int)$m[2] : 0;
        } elseif (preg_match('/\b(?:a|vers|at)\s*(\d{1,2}):(\d{2})\b/u', $text, $m) || preg_match('/\b(\d{1,2}):(\d{2})\b/u', $text, $m)) {
            $hour = (int)$m[1]; $minute = (int)$m[2];
        } elseif (preg_match('/\b(\d{1,2})\s*(am|pm|a\.m\.|p\.m\.)\b/u', $text, $m)) {
            $hour = (int)$m[1]; $minute = 0;
            if ($hour < 1 || $hour > 12) return null;
            $isPm = in_array($m[2], ['pm', 'p.m.'], true);
            $hour = $isPm ? (($hour % 12) + 12) : ($hour % 12);
        } else {
            if (preg_match('/\b(apres midi|afternoon)\b/u', $text)) return '14:00';
            if (preg_match('/\b(soir|evening)\b/u', $text)) return '17:00';
            if (preg_match('/\b(matin|morning)\b/u', $text)) return '09:00';
            return null;
        }
        if ($hour > 23 || $minute > 59) return null;
        // Comprend « 3pm », « 3 de l'apres-midi » et « 3 du soir ».
        if ($hour >= 1 && $hour <= 12 && preg_match('/\b' . $hour . '\s*(pm|p\.m\.|du soir|de l apres midi)\b/u', $text)) $hour = ($hour % 12) + 12;
        elseif ($hour >= 1 && $hour <= 12 && preg_match('/\b' . $hour . '\s*(am|a\.m\.|du matin)\b/u', $text)) $hour = $hour % 12;
        return sprintf('%02d:%02d', $hour, $minute);
    }

    private function extractMotif(string $text): string
    {
        $motif = $text;
        $patterns = [
            '/\b(je suis|je me sens|je voudrais|je veux|j aimerais|j ai besoin de|je cherche|je souhaite|prendre|avoir|book|i want|i need|i would like|can i get|make me|appointment|rendez vous|rdv|un|une|le|la|les|a|at|an|the|next|with|for|to|i|need|want|please|pour|avec|voir|consulter|chez|docteur|medecin|doctor|svp|s il vous plait|parce que|car)\b/u',
            '/\b(psychologue|psychologues|psychologist|psychologists|psychology|psychotherapie|therapeute|therapist|psycho|psy|psychiatre|psychiatres|psychiatrist|psychiatrists|psychiatrie|addictologue|addictologues|addictologist|addictology|addictologie|specialiste des addictions|addiction specialist)\b/u',
            '/\b(demain|tomorrow|apres demain|day after tomorrow|aujourd hui|today|lundi|monday|mardi|tuesday|mercredi|wednesday|jeudi|thursday|vendredi|friday|samedi|saturday|dimanche|sunday|cette semaine|this week|semaine prochaine|next week|fin de semaine|ce weekend|ce week end|this weekend|dans|in)\b/u',
            '/\b\d{4}-\d{1,2}-\d{1,2}\b|\b\d{1,2}[\/. -]\d{1,2}[\/. -]\d{4}\b|\b\d{1,2}\s*h\s*\d{0,2}\b|\b\d{1,2}:\d{2}\b|\b\d{1,2}\s*(am|pm|a\.m\.|p\.m\.)\b/u',
            '/\b(le matin|du matin|matin|morning|l apres midi|de l apres midi|apres midi|afternoon|le soir|du soir|soir|evening)\b/u',
            '/\b(\d{1,2})\s+(jour|jours|day|days)\b/u'
        ];
        foreach ($patterns as $pattern) $motif = preg_replace($pattern, ' ', $motif);
        $motif = preg_replace('/\s+/u', ' ', trim($motif, " \t\n\r\0\x0B,.;:!?-"));
        $motif = preg_replace('/^(de|du|des|d|the|about|for|because|car)\s+/u', '', $motif);
        $motif = preg_replace('/\b(stresse|stressee|stress|anxieux|anxieuse|anxiety)\b/u', 'anxiete', $motif);
        return trim($motif);
    }
}
