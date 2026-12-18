# Journal IA : ETU5112
> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.
- **Nom et prénom** : NOMENA FITIA Fanojoniaina
- **Numéro d'étudiant** : ETU5112

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 16:40| Grok | Comment calculer le montant (R5 R6 R7) avec division entière et arrondi à la centaine supérieure | Fonction proposée avec intdiv et % 100. J'ai gardé la structure et adapté les noms de variables | Jeux N2-01 à N2-09 (montants exacts) | 4dfbc179f0bbe7e4b79646c82aaf970e1d0bdea2|
| 2 | 2026-12-18 | Grok | Route POST /annuler/@id et règle R8 (pourcentages de remboursement) | Code proposé pour les 4 cas d'écart + refus. J'ai gardé la logique et reformulé les messages d'erreur | Jeux N2-10 à N2-19 |  |

## Bilan personnel
- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
  L'IA a d'abord suggéré `ceil()` pour l'arrondi, ce qui introduit des flottants. J'ai vérifié avec l'exemple de l'énoncé (467 775 → 467 800) et j'ai remplacé par le calcul avec le reste.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA :
  Le calcul de l'écart en jours avec `DateTime::diff` et le parcours jour par jour pour R4 (déjà fait au niveau 1).

