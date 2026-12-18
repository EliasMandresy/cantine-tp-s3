# Journal de travail : ETU5056

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** :  ANDRIAMIHAJAVOLA Elias Mandresy
- **Numéro d'étudiant** : ETU5056
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/EliasMandresy/cantine-tp-s3
- **Binôme** : NOMENA FITIA Fanojoniaina (ETU5112)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:00 | Dépôt public créé, premier commit « Répertoire de départ » | 5ea9bd805e48b3d04b8f3e7f0646d622a87d018e | Page d'accueil affichée | Relu par (5112) |
| 2026-12-18 15:00 | T1:route POST /reserver,montant 0 | fbf07f4465a988d269f3e641677de8e2888c1572 | N1-09, N1-17(acceptés) | Relu par (5112) |
| 2026-12-18 15:45 | T2:R1,R2 | f8952839d7f479772a7e7d0a0cc47b77d7cad9de | N1-01 a N1-14 | Relu par (5112) |
| 2026-12-18 16:30 | T3:R3,R4 |  | N1-15 à N1-24 | Relu par (5112) |


## Difficultés rencontrées

Problème : Les dates inexistantes (comme 2026-02-30) ou mal formatées passaient parfois la validation.

Cause trouvée : DateTime::createFromFormat('Y-m-d', ...) reporte automatiquement les dates qui débordent au mois suivant au lieu de renvoyer false.

Solution : Utiliser le format '!Y-m-d' et vérifier strictement que $d !== false && $d->format('Y-m-d') === $texte dans dateValide().

## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
