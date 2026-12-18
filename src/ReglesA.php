<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * Tâche T2 (étudiant A) : règles R1 et R2 du niveau 1.
 *
 * ReglesA::verifier() renvoie le message du PREMIER refus rencontré,
 * ou null si tout est correct. L'ordre est imposé par l'énoncé : R1 puis R2.
 */
final class ReglesA
{
    public static function verifier(array $d, PDO $pdo): ?string
    {
        $erreur = self::r1($d, $pdo);

        if ($erreur !== null) {
            return $erreur;
        }

        return self::r2($d);
    }

    /**
     * R1 · Saisies correctes : nom (1 à 40 caractères), couverts (entier de 1 à 50),
     * menu présent dans la table menus.
     */
    private static function r1(array $d, PDO $pdo): ?string
    {
        $client = trim((string) ($d['client'] ?? ''));
        $longueur = mb_strlen($client, 'UTF-8');

        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit contenir de 1 à 40 caractères.';
        }

        $couverts = trim((string) ($d['couverts'] ?? ''));
        if (!preg_match('/^\d+$/', $couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        $menu = trim((string) ($d['menu'] ?? ''));
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);

        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : le menu « ' . $menu . ' » n\'existe pas.';
        }

        return null;
    }

    /**
     * R2 · Dates correctes : format AAAA-MM-JJ et date réelle,
     * fin >= début, durée de 5 jours au plus (premier et dernier jour compris).
     */
    private static function r2(array $d): ?string
    {
        $debut = self::dateReelle((string) ($d['date_debut'] ?? ''));
        $fin = self::dateReelle((string) ($d['date_fin'] ?? ''));

        if ($debut === null) {
            return 'R2 : la date de début doit être au format AAAA-MM-JJ et exister vraiment.';
        }

        if ($fin === null) {
            return 'R2 : la date de fin doit être au format AAAA-MM-JJ et exister vraiment.';
        }

        if ($fin < $debut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        $jours = (int) $debut->diff($fin)->format('%a');
        if ($jours > 4) {
            return 'R2 : la durée ne peut pas dépasser 5 jours.';
        }

        return null;
    }

    /**
     * Une date est réelle seulement si elle existe vraiment ET si elle est
     * saisie exactement en AAAA-MM-JJ (createFromFormat accepte 2026-02-30
     * et le transforme en 2 mars : on compare le texte reformatté au texte saisi).
     */
    private static function dateReelle(string $texte): ?DateTime
    {
        $date = DateTime::createFromFormat('!Y-m-d', $texte);

        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }
}
