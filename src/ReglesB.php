<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

/**
 * Tâche T3 (étudiant B) : règles R3 et R4 du niveau 1.
 */
final class ReglesB
{
    public static function verifier(array $d, PDO $pdo, string $dateJour): ?string
    {
        $erreur = self::r3($d, $dateJour);
        if ($erreur !== null) {
            return $erreur;
        }

        return self::r4($d, $pdo);
    }

    /**
     * R3 · Délai de préparation : le premier jour doit être au moins
     * deux jours après la date du jour.
     */
    private static function r3(array $d, string $dateJour): ?string
    {
        $aujourdHui = self::dateReelle($dateJour);
        $debut = self::dateReelle((string) ($d['date_debut'] ?? ''));

        if ($aujourdHui === null) {
            return 'R3 : la date du jour doit être au format AAAA-MM-JJ et exister vraiment.';
        }

        if ($debut === null) {
            return 'R3 : la date de début doit être au format AAAA-MM-JJ et exister vraiment.';
        }

        $ecart = (int) $aujourdHui->diff($debut)->format('%r%a');
        if ($ecart < 2) {
            return 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
        }

        return null;
    }

    /**
     * R4 · Disponibilité : vérifier la capacité totale de chaque jour
     * de la période. Les réservations annulées ne sont pas comptées.
     */
    private static function r4(array $d, PDO $pdo): ?string
    {
        $debut = self::dateReelle((string) ($d['date_debut'] ?? ''));
        $fin = self::dateReelle((string) ($d['date_fin'] ?? ''));

        if ($debut === null || $fin === null) {
            return 'R4 : les dates de réservation sont invalides.';
        }

        $couvertsDemandes = (int) $d['couverts'];
        $jour = $debut;

        while ($jour <= $fin) {
            $texteJour = $jour->format('Y-m-d');
            $stmt = $pdo->prepare(
                'SELECT COALESCE(SUM(couverts), 0)
                 FROM reservations
                 WHERE statut = :statut
                   AND date_debut <= :jour
                   AND date_fin >= :jour'
            );
            $stmt->execute([
                ':statut' => 'confirmee',
                ':jour' => $texteJour,
            ]);

            $couvertsDejaReserves = (int) $stmt->fetchColumn();
            if ($couvertsDejaReserves + $couvertsDemandes > 120) {
                return 'R4 : la cantine dépasse 120 couverts le ' . $texteJour . '.';
            }

            $jour = $jour->modify('+1 day');
        }

        return null;
    }

    private static function dateReelle(string $texte): ?DateTimeImmutable
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }
}
