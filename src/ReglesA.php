<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * Tâches de l'étudiant A :
 *   - T2 : règles R1 et R2 du niveau 1 ;
 *   - T6 : règle R8, l'annulation avec remboursement.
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
     * R8 · Annulation avec remboursement (tâche T6).
     *
     * Écart = jours entre la date du jour et le premier jour de la réservation.
     *   7 jours ou plus  -> 100 %
     *   3 à 6 jours      ->  50 %
     *   0 à 2 jours      ->   0 %
     *   écart négatif    -> refus (la réservation a déjà commencé)
     *
     * Refus aussi : numéro inconnu, réservation déjà annulée.
     * Accepté : la ligne reste, statut = 'annulee', date_annulation et
     * remboursement sont remplis, le montant d'origine est conservé.
     * Renvoie le message de refus, ou null si l'annulation a été faite.
     */
    public static function annuler(string $id, string $dateJour, PDO $pdo): ?string
    {
        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return 'R8 : aucune réservation n° ' . $id . '.';
        }

        if ($reservation['statut'] === 'annulee') {
            return 'R8 : la réservation n° ' . $id . ' est déjà annulée.';
        }

        $dateDuJour = self::dateReelle($dateJour);
        $debut = self::dateReelle((string) $reservation['date_debut']);

        if ($dateDuJour === null || $debut === null) {
            return 'R8 : la date du jour doit être au format AAAA-MM-JJ et exister vraiment.';
        }

        $ecart = (int) $dateDuJour->diff($debut)->format('%r%a');

        if ($ecart < 0) {
            return 'R8 : la réservation n° ' . $id . ' a déjà commencé, annulation refusée.';
        }

        if ($ecart >= 7) {
            $pourcent = 100;
        } elseif ($ecart >= 3) {
            $pourcent = 50;
        } else {
            $pourcent = 0;
        }

        $remboursement = intdiv((int) $reservation['montant'] * $pourcent, 100);

        $update = $pdo->prepare(
            'UPDATE reservations
                SET statut = :statut, date_annulation = :date_annulation, remboursement = :remboursement
              WHERE id = :id'
        );
        $update->execute([
            'statut' => 'annulee',
            'date_annulation' => $dateDuJour->format('Y-m-d'),
            'remboursement' => $remboursement,
            'id' => $id,
        ]);

        return null;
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
