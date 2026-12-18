# Journal de travail : ETU004770

- **Nom et prénom** : Tsimahafotsy Dera Andriantsiresy
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/Beloha06/cantine-s3-nomenjanahary-tsimahafotsy
- **Binôme** : Kiady Eddy Nomenjanahary

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T3 : délai R3 et disponibilité R4 | 58eb35e | N1-15 à N1-24 vérifiés sur les cas représentatifs | Code révisé avec l'étudiant A |
| 2026-12-18 | T5 : calcul du montant R5, R6 et R7 | 7f4850e | N2-01 à N2-09 : 9/9 OK | Code révisé avec l'étudiant A |
| 2026-12-18 | T5 : enregistrement et affichage du montant | a73a9ee | N2-01, N2-04, N2-09 vérifiés sur la route HTTP | Code révisé avec l'étudiant A |
| 2026-12-18 | T7 : jeux d'essai du niveau 2 | a73a9ee | N2-01 à N2-19 : 19/19 OK | Annulations R8 vérifiées avec le code de l'étudiant A |

## Difficultés rencontrées

Le premier push a été rejeté parce que le dépôt distant avait déjà reçu le T6 de l'étudiant A. Le problème a été résolu avec `git pull --rebase origin main`, puis un nouveau push.

## Apprentissages

La disponibilité doit être vérifiée jour par jour et seule la somme des réservations confirmées compte. Pour les prix, l'ordre base, majoration, remise puis arrondi doit être respecté avec des nombres entiers.
