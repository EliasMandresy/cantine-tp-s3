# Journal IA : ETU5056

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : ANDRIAMIHAJAVOLA Elias Mandresy
- **Numéro d'étudiant** : ETU5056

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:30| Grok | Comment lire les champs d'un formulaire POST avec Flight PHP et réafficher la page avec un message de succès ? | Elle a proposé `Flight::request()->data` et `Flight::render('accueil', [...])` avec les clés message, type, saisie. j'ai adapté le code avec `$_POST` dans mon code | Testé : le bouton Réserver enregistre bien une ligne et affiche le message. | fbf07f4465a988d269f3e641677de8e2888c1572 |
| 2 | 2026-12-18 15:40| Grok | Comment vérifier en PHP qu'une date au format AAAA-MM-JJ existe vraiment ? | Utiliser `DateTime::createFromFormat('!Y-m-d', $texte)` puis comparer `$d->format('Y-m-d') === $texte`.j'ai mis cette fonction `dateValide()` dans le code. | Jeu d'essai N1-11 (2026-02-30) → bien refusé avec R2. | |
## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA :
