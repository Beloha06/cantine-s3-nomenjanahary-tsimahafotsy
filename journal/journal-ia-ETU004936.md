# Journal IA : ETU004936

- **Nom et prénom** : Nomenjanahary Kiady Eddy
- **Numéro d'étudiant** : ETU004936

> **L'IA (opencode, assistant en terminal) m'a aidé tout au long du projet** :
> lecture de l'énoncé, écriture et explication des règles, tests, et aide Git.
> Je n'ai rien gardé sans le vérifier : chaque réponse a été testée avec les
> jeux d'essai du sujet avant d'être acceptée, et je sais expliquer et modifier
> chaque ligne du code livré.

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | opencode (assistant IA, terminal) | Lire l'énoncé et `AIDE-GIT.md`, lister les tâches de l'étudiant A | **Gardée.** Le plan correspond à la répartition du sujet (T1, T2, T6 pour A ; T4, T7, T8 en commun) | Chaque tâche a bien été livrée dans l'ordre du plan | 9007b1e |
| 2 | 2026-12-18 | opencode | Écrire la route `POST /reserver` (T1) : lecture du formulaire, enregistrement, message | **Gardée.** Même méthode que l'aide-mémoire de `NOTES.md` (`Flight::request()->data->getData()`) | N1-09 et N1-17 : réservation enregistrée avec `montant = 0`, `statut = confirmee` | 4b17bfe |
| 4 | 2026-12-18 | opencode | Écrire R8 et la route `POST /annuler/@id` (T6) | **Gardée.** J'ai vérifié moi-même les bornes des paliers (7 jours → 100 %, 3 jours → 50 %, sinon 0 %) et l'interdiction de `DELETE` | N2-10 à N2-19 : 10/10 ; en base : `statut = annulee`, `remboursement` juste, `montant` d'origine conservé | 95fdf1e |
| 5 | 2026-12-18 | opencode | Répondre aux 6 questions de réflexion de `NOTES.md` | 6959217 |
| 6 | 2026-12-18 | opencode | Relire le code de B (`ReglesB.php`) et le résumer avant de le valider | **Gardée après vérification.** Le résumé correspond au code réel : `statut = 'confirmee'` dans R4, ordre majoration → remise → arrondi, `intdiv` partout | N1-15 à N1-24 et N2-01 à N2-09 : 19/19 OK (tâches T4 et T7) | 0a74d97, 01a7c8e |
| 7 | 2026-12-18 | opencode | Aide Git : push refusé, branches divergentes, jeton d'accès, étiquettes | **Gardée.** Procédure conforme à `AIDE-GIT.md` (pull, fusion, tag) | `git log --oneline` et `git ls-remote` : commits et tags visibles en ligne | ca3f715 |

## Bilan personnel

- **Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vue** : le script de test proposé pour les jeux d'essai avait oublié un argument pour le cas N1-20 — le test affichait « ECHEC » alors que le code était correct. J'ai vu que l'erreur venait du test, pas du code, et elle a été corrigée. De même, un `git init` lancé dans le mauvais dossier a été repéré grâce aux messages d'erreur de permission.
- **Une partie de mon code que je sais expliquer sans l'aide de l'IA** : les paliers de R8 (7 jours ou plus → 100 %, 3 à 6 jours → 50 %, sinon 0 %), l'ordre des contrôles R1 → R2 → R3 → R4 avec un seul message de refus, et l'arrondi à la centaine supérieure avec `montant % 100`.
