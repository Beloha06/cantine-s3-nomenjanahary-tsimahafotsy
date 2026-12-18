<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\ReglesA;
use PDOException;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});


Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    // Champs relus et conservés pour remplir à nouveau le formulaire.
    $saisie = [
        'client' => (string) ($donnees['client'] ?? ''),
        'menu' => (string) ($donnees['menu'] ?? ''),
        'couverts' => (string) ($donnees['couverts'] ?? ''),
        'date_debut' => (string) ($donnees['date_debut'] ?? ''),
        'date_fin' => (string) ($donnees['date_fin'] ?? ''),
    ];
    $dateJour = (string) ($donnees['date_jour'] ?? '');

    // Ordre imposé : R1, R2, R3, R4 — le premier refus s'affiche seul.
    $erreur = ReglesA::verifier($donnees, $pdo);

    // T3 : R3 et R4 — la classe ReglesB du binôme est branchée automatiquement
    // dès que son fichier src/ReglesB.php est poussé (à retirer/valider en T4).
    if ($erreur === null && class_exists(\App\ReglesB::class)) {
        $erreur = \App\ReglesB::verifier($donnees, $pdo, $dateJour);
    }

    if ($erreur !== null) {
        $message = $erreur;
        $type = 'erreur';
    } else {
        try {
            $montant = \App\ReglesB::calculerMontant($donnees, $pdo, $dateJour);

            $stmt = $pdo->prepare(
                'INSERT INTO reservations
                    (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
                 VALUES
                    (:client, :menu, :couverts, :date_debut, :date_fin, :montant, \'confirmee\', :date_reservation)'
            );
            $stmt->execute([
                'client' => trim($saisie['client']),
                'menu' => $saisie['menu'],
                'couverts' => $saisie['couverts'],
                'date_debut' => $saisie['date_debut'],
                'date_fin' => $saisie['date_fin'],
                'montant' => $montant,
                'date_reservation' => $dateJour,
            ]);

            $message = 'Réservation n° ' . $pdo->lastInsertId()
                . ' enregistrée : montant de ' . number_format($montant, 0, '', ' ') . ' Ar.';
            $type = 'succes';
        } catch (PDOException) {
            $message = 'La réservation n\'a pas pu être enregistrée (données refusées par la base).';
            $type = 'erreur';
        }
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour !== '' ? $dateJour : '2026-03-02',
    ]);
});

// Annulation d'une réservation (T6) : les boutons « Annuler » appellent cette route.
Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $dateJour = (string) ($donnees['date_jour'] ?? '');

    $erreur = ReglesA::annuler($id, $dateJour, $pdo);

    if ($erreur !== null) {
        $message = $erreur;
        $type = 'erreur';
    } else {
        $stmt = $pdo->prepare('SELECT remboursement FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $remboursement = (int) $stmt->fetchColumn();

        $message = 'Annulation de la réservation n° ' . $id . ' acceptée : remboursement de '
            . number_format($remboursement, 0, '', ' ') . ' Ar.';
        $type = 'succes';
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $dateJour !== '' ? $dateJour : '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
