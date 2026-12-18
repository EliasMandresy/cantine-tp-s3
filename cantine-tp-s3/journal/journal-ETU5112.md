# Journal de travail : ETU5112
> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : NOMENA FITIA Fanojoniaina
- **Numéro d'étudiant** : ETU5112
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/EliasMandresy/cantine-tp-s3
- **Binôme** : ANDRIAMIHAJAVOLA Elias Mandresy (ETU5056)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 16:32 | R5 + R6 : calcul prix de base, majoration express, remise grand groupe |4dfbc179f0bbe7e4b79646c82aaf970e1d0bdea2   | N2-01 à N2-04, N2-06, N2-07 | Relu par Elias (5056) |
| 2026-12-18 17:30 | R7 + R8 : arrondi centaine supérieure + route POST /annuler/@id |  | N2-05, N2-08, N2-09, N2-10 à N2-19 | Relu par Elias (A) |

## Difficultés rencontrées

- Calcul de l'arrondi à la centaine supérieure : j'ai d'abord utilisé `ceil($montant / 100) * 100` mais cela donnait des flottants. Solution finale avec le reste (`% 100`) et `intdiv` pour rester en entiers.
- Distinction des pourcentages de remboursement R8 (7j+, 3-6j, 0-2j) : bien tester les cas limites (écart = 7, 3, 2).

## Apprentissages

- L'ordre strict base → majoration → remise → arrondi est obligatoire ; inverser les étapes change le résultat final.
- Toujours travailler avec des entiers (`intdiv`) pour l'argent en Ariary afin d'éviter les erreurs de précision des flottants.