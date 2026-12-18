# Journal de travail : ETU004936

- **Nom et prénom** : Nomenjanahary Kiady Eddy
- **Numéro d'étudiant** : ETU004936
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Beloha06/cantine-s3-nomenjanahary-tsimahafotsy
- **Binôme** : Tsimahafotsy Dera Andriantsiresy (ETU004770)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Dépôt public créé, premier commit « Projet de départ » | 9007b1e | Page d'accueil affichée, 10 réservations de démonstration | B a cloné le dépôt et lancé le site : même liste |
| 2026-12-18 | T1 : route `POST /reserver`, enregistrement avec montant 0, message | 4b17bfe | N1-09, N1-17 (réservation enregistrée, `statut = confirmee`, `date_reservation = 2026-03-02`) | Testé par B lors de son T7 (commit 2fea25f) |
| 2026-12-18 | T2 : R1 (nom, couverts, menu) et R2 (dates, durée) dans `src/ReglesA.php` | 1eeb328 | N1-01 à N1-08, N1-10 à N1-14 : 14/14 OK, aucune ligne insérée lors d'un refus | Relu par B pendant son T7 |
| 2026-12-18 | T6 : route `POST /annuler/@id` et règle R8 (paliers 100/50/0 %) | 95fdf1e | N2-10 à N2-19 : 10/10 OK ; vérifié en base que le montant d'origine est conservé | B a rejoué les annulations dans son T7 |
| 2026-12-18 | NOTES : identités, décisions d'organisation, réponses aux 6 questions | 6959217 | — | Relu par B, identifiant GitHub de B ajouté (ca3f715) |
| 2026-12-18 | T4 : jeux d'essai du niveau 1 sur le code de B (R3, R4) | 0a74d97 | N1-15 à N1-24 : 10/10 OK, aucune correction demandée | Étiquette `niveau-1` posée sur ce commit |
| 2026-12-18 | T7 : jeux d'essai du niveau 2 sur le code de B (montants R5-R7) | 01a7c8e | N2-01 à N2-09 : 9/9 OK (60 000 → 467 800 Ar) | Vérifié ensemble : 34/34 cas au total |
| 2026-12-18 | T8 : journaux, étiquettes `niveau-1` et `niveau-2`, vérification du dépôt | à compléter après le commit | Les 34 cas relus une dernière fois | Dépôt vérifié en ligne avec B : tags et `journal/` visibles |

## Difficultés rencontrées

- **`git init` dans le mauvais dossier.** Les commandes ont été lancées dans le dossier personnel au lieu du projet : Git a essayé d'ajouter tout le dossier (warnings de permissions sur `Ando/apache-tomcat`). Solution : vérifier `pwd` avant, supprimer le `.git` parasite, tout recommencer dans `cantine-tp-s3`.
- **Push refusé (`fetch first`).** B avait poussé avant moi. Solution : `git pull` puis `git push`. Git a ensuite demandé comment réconcilier les branches : `git config pull.rebase false` (fusion).
- **Mot de passe refusé par GitHub.** Le mot de passe du compte ne marche plus pour git : il faut un jeton d'accès personnel (Settings → Developer settings → Personal access tokens → `repo`), collé à la place du mot de passe.

## Apprentissages

Le rythme `git pull` avant la tâche et `git push` après chaque commit permet de travailler en parallèle sans conflit, à condition de n'utiliser qu'un fichier par tâche. J'ai aussi compris pourquoi les règles s'appliquent dans un ordre fixe (un seul message clair pour le client) et pourquoi la date du jour vient du formulaire : sans cela, les jeux d'essai donneraient d'autres résultats selon le jour.
