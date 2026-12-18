# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | Nomenjanahary Kiady Eddy | ETU004936 | Beloha06 |
| Étudiant B | Tsimahafotsy Dera Andriantsiresy | ETU004770 | (à compléter par B) |

Adresse du dépôt public : https://github.com/Beloha06/cantine-s3-nomenjanahary-tsimahafotsy

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

**Un fichier par tâche** (conseil de l'énoncé, pour éviter les conflits Git) :

| Fichier | Tâche | Contenu |
|---|---|---|
| `public/index.php` | T1, T6 | routes `POST /reserver` et `POST /annuler/@id` (A) |
| `src/ReglesA.php` | T2, T6 | R1, R2 (A) et R8 (A) |
| `src/ReglesB.php` | T3 | R3 et R4 (B) |
| `src/Montant.php` | T5 | R5, R6, R7 (B) |

**Interface convenue avec le binôme** (elle est déjà appelée dans `public/index.php`) :

```php
\App\ReglesB::verifier(array $donnees, PDO $pdo, string $dateJour): ?string
// retourne le message du premier refus R3/R4, ou null si tout est correct
```

La route appelle `ReglesA` (R1, R2) puis `ReglesB` (R3, R4) : l'ordre des
contrôles est donc bien R1 → R2 → R3 → R4, et le premier refus s'affiche seul.

**Argent** : entiers uniquement, `intdiv()` pour les divisions, aucune lecture
de l'horloge du serveur (`date()` interdit) : la date du jour vient du champ
`date_jour` du formulaire.

---

## Relecture croisée

| Date | Tâche relue | Qui | Résultat |
|---|---|---|---|
| 2026-12-18 | T3 de B : R3 et R4 (`src/ReglesB.php`) | A | Code lu ligne à ligne puis testé : **N1-15 → N1-24 = 10/10 OK**, aucune correction demandée. Vérifié : R3 compare l'écart à 2 jours (`< 2` refuse), R4 ne somme que les lignes `statut = 'confirmee'` et avance d'un jour en jour sur toute la période. |
| 2026-12-18 | T5 de B : R5, R6, R7 (`ReglesB::calculerMontant`) | A | Code lu puis testé : **N2-01 → N2-09 = 9/9 OK**, aucun montant faux. Vérifié : l'ordre est bien base → majoration (écart de 2 à 4 jours) → remise (`repas >= 100`) → arrondi avec `montant % 100`, et tout est en `intdiv` (aucune division à virgule). |

---

## Réponses aux questions de réflexion

### Niveau 1

1. Parce que le navigateur est sur l'ordinateur du client : on peut le modifier
   ou envoyer la demande avec un autre outil, et ainsi contourner les contrôles.
   Si la règle n'est vérifiée que dans le navigateur, elle ne protège rien.
   On revérifie donc tout **côté serveur**, qui ne fait confiance à personne.

2. La règle est appliquée dans la requête de R4 (`src/ReglesB.php`) : la somme
   des couverts déjà réservés ne prend que les lignes `statut = 'confirmee'`,
   les lignes `'annulee'` sont exclues. Si on l'oubliait, Mme Hanta verrait
   des **refus à tort** : les places libérées par une annulation resteraient
   bloquées (par exemple les 50 couverts de Rasoa Hanta, annulée, continueraient
   à compter le 10 mars et les clients seraient refusés alors qu'il reste de la place).

3. Un ordre fixe donne un résultat prévisible et un seul message clair au
   client (sinon il recevrait plusieurs refus en même temps et ne saurait pas
   par quoi commencer). Exemple de saisie qui viole deux règles à la fois :
   client vide **et** date de fin avant la date de début → c'est **R1** qui
   s'affiche, car le nom du client est contrôlé avant les dates.

### Niveau 2

1. En PHP, `0.1 + 0.2 == 0.3` vaut **`false`** : la somme donne
   `0.30000000000000004441` alors que `0.3` vaut `0.29999999999999998890`.
   Les nombres à virgule sont stockés en binaire et ne peuvent pas représenter
   exactement toutes les décimales : des erreurs d'arrondi s'ajoutent alors
   qu'on additionne ou qu'on calcule un pourcentage, et l'argent devient faux.
   Avec des entiers, chaque Ariary est compté exactement ; ici aucune division
   ne produit de centimes (les prix sont des multiples de 500), et l'arrondi
   final se fait à la centaine entière.

2. On garde la ligne annulée pour ne pas perdre l'historique. Avec un
   `DELETE` on perdrait notamment : (1) **le montant d'origine et le montant
   remboursé** — impossible de justifier ce que la cantine a réellement facturé
   et remboursé ; (2) **la date d'annulation et les informations du client**
   (nom, menu, période) — Mme Hanta ne verrait plus du tout que ce client avait
   réservé, et la liste perdrait toute trace de l'opération.

3. Passer la date du jour en paramètre rend les tests **reproductibles** : les
   jeux d'essai du sujet (date du jour `2026-03-02`) donnent les mêmes résultats
   le jour de la séance comme le lendemain, et on peut relancer les tests autant
   de fois qu'on veut pour corriger une erreur. Deuxième avantage : on peut
   tester des dates que l'horloge ne permettrait pas (cas N2-14 avec la date
   `2026-03-06`, cas N2-17 avec un écart négatif) sans attendre que ce jour
   arrive ni sans toucher à l'horloge du serveur.
