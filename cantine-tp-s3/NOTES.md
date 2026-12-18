# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | | ETU005056 | EliasMandresy |
| Étudiant B | | ETU005112 | groupebetax |

Adresse du dépôt public : https://github.com/EliasMandresy/cantine-tp-s3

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

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles côté navigateur (HTML) ne sont qu'une aide et peuvent être contournés (outils de développement, curl, requête forgée). Il faut donc tout revalider en PHP avant d'enregistrer en base.
2. C'est dans couvertsDuJour() de public/index.php, via le filtre SQL WHERE statut = :statut avec 'confirmee'. Sans ce filtre, les places annulées resteraient comptées et Mme Hanta verrait des refus R4 injustifiés (par exemple sur le cas N1-22 le 2026-03-10).
3. Un ordre fixe (R1 → R2 → R3 → R4) rend les refus prévisibles et évite de traiter des données invalides. Par exemple, couverts = 0 (R1) avec un début le 2026-03-02 (R3) affiche R1.

### Niveau 2

1. Les nombres à virgule flottante (IEEE 754) représentent mal certaines décimales : en PHP, 0.1 + 0.2 == 0.3 est faux (0.30000000000000004). Garder les montants en entiers (Ariary) et utiliser intdiv() évite les erreurs d'arrondi cumulées.
2. Marquer la réservation annulee conserve l'historique : on garde notamment le montant initial (et la date_reservation) ainsi que la date_annulation et le remboursement pour la comptabilité et les litiges.
3. Passer la date du jour en paramètre permet de rejouer exactement les mêmes jeux d'essai (comme 2026-03-02 ou 2026-03-06) quel que soit le moment réel, et de tester facilement les cas limites (veille, jour J, réservation déjà commencée) sans modifier l'horloge système.
