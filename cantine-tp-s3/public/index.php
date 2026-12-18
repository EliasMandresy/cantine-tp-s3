<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

function dateValide(string $texte): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $texte);
    return $d !== false && $d->format('Y-m-d') === $texte;
}

function ecartJours(string $debut, string $fin): int
{
    $a = new DateTime($debut);
    $b = new DateTime($fin);
    return (int) $a->diff($b)->format('%r%a');
}

function dureePeriode(string $debut, string $fin): int
{
    return ecartJours($debut, $fin) + 1;
}

function couvertsDuJour(PDO $pdo, string $jour): int
{
    $sql = 'SELECT COALESCE(SUM(couverts), 0)
            FROM reservations
            WHERE statut = :statut
              AND date_debut <= :jour
              AND date_fin   >= :jour';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':statut' => 'confirmee', ':jour' => $jour]);
    return (int) $stmt->fetchColumn();
}
function calculerMontant(PDO $pdo, string $menu, int $couverts, string $dateDebut, string $dateFin, string $dateJour): int
{
    $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    $prixCouvert = (int) $stmt->fetchColumn();

    $nbJours = dureePeriode($dateDebut, $dateFin);
    $repas   = $couverts * $nbJours;
    $base    = $repas * $prixCouvert;

    $ecart = ecartJours($dateJour, $dateDebut);
    $apresMajoration = $base;
    if ($ecart >= 2 && $ecart <= 4) {
        $apresMajoration = $base + intdiv($base * 10, 100);
    }
    $apresRemise = $apresMajoration;
    if ($repas >= 100) {
        $apresRemise = $apresMajoration - intdiv($apresMajoration * 10, 100);
    }
    $reste = $apresRemise % 100;
    if ($reste === 0) {
        return $apresRemise;
    }
    return $apresRemise + (100 - $reste);
}
Flight::route('GET /', function () {
    $pdo = Database::connexion();
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => null,
        'type'         => 'succes',
        'saisie'       => [],
        'dateJour'     => '2026-03-02',
    ]);
});

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();

    $client    = trim($_POST['client'] ?? '');
    $menu      = $_POST['menu'] ?? '';
    $couvertsT = $_POST['couverts'] ?? '';
    $dateDebut = $_POST['date_debut'] ?? '';
    $dateFin   = $_POST['date_fin'] ?? '';
    $dateJour  = $_POST['date_jour'] ?? '2026-03-02';

    $saisie = [
        'client'     => $client,
        'menu'       => $menu,
        'couverts'   => $couvertsT,
        'date_debut' => $dateDebut,
        'date_fin'   => $dateFin,
    ];

    $message = null;
    $type    = 'erreur';


    if ($client === '' || mb_strlen($client) > 40) {
        $message = 'R1 : le nom du client doit contenir entre 1 et 40 caractères.';
    } elseif (!ctype_digit($couvertsT) || (int)$couvertsT < 1 || (int)$couvertsT > 50) {
        $message = 'R1 : le nombre de couverts doit être un entier entre 1 et 50.';
    } else {
        $stmt = $pdo->prepare('SELECT code FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ($stmt->fetch() === false) {
            $message = 'R1 : le menu choisi n\'existe pas.';
        }
    }

    if ($message === null) {
        if (!dateValide($dateDebut) || !dateValide($dateFin)) {
            $message = 'R2 : les dates doivent être au format AAAA-MM-JJ et exister vraiment.';
        } elseif ($dateFin < $dateDebut) {
            $message = 'R2 : la date de fin ne peut pas être avant la date de début.';
        } elseif (dureePeriode($dateDebut, $dateFin) > 5) {
            $message = 'R2 : la durée ne peut pas dépasser 5 jours.';
        }
    }


    if ($message === null) {
        if (ecartJours($dateJour, $dateDebut) < 2) {
            $message = 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
        }
    }


    if ($message === null) {
        $couverts = (int) $couvertsT;
        $jour = new DateTime($dateDebut);
        $fin  = new DateTime($dateFin);
        while ($jour <= $fin) {
            $j = $jour->format('Y-m-d');
            $deja = couvertsDuJour($pdo, $j);
            if ($deja + $couverts > 120) {
                $message = 'R4 : pas assez de places le ' . $j . ' (déjà ' . $deja . ' couverts réservés).';
                break;
            }
            $jour->modify('+1 day');
        }
    }

    if ($message === null) {
        $couverts = (int) $couvertsT;
        $montant  = calculerMontant($pdo, $menu, $couverts, $dateDebut, $dateFin, $dateJour);

        $stmt = $pdo->prepare(
            'INSERT INTO reservations
             (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, remboursement)
             VALUES
             (:client, :menu, :couverts, :debut, :fin, :montant, :statut, :date_res, 0)'
        );
        $stmt->execute([
            ':client'   => $client,
            ':menu'     => $menu,
            ':couverts' => $couverts,
            ':debut'    => $dateDebut,
            ':fin'      => $dateFin,
            ':montant'  => $montant,
            ':statut'   => 'confirmee',
            ':date_res' => $dateJour,
        ]);

        $message = 'Réservation enregistrée (n° ' . $pdo->lastInsertId() . '). Montant : '
            . number_format($montant, 0, '', ' ') . ' Ar.';
        $type    = 'succes';
        $saisie  = [];
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => $saisie,
        'dateJour'     => $dateJour,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $pdo      = Database::connexion();
    $dateJour = $_POST['date_jour'] ?? '2026-03-02';

    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $res = $stmt->fetch();

    $message = null;
    $type    = 'erreur';

    if ($res === false) {
        $message = 'R8 : numéro de réservation inconnu.';
    } elseif ($res['statut'] === 'annulee') {
        $message = 'R8 : cette réservation est déjà annulée.';
    } else {
        $ecart = ecartJours($dateJour, $res['date_debut']);

        if ($ecart < 0) {
            $message = 'R8 : impossible d\'annuler une réservation déjà commencée.';
        } else {
            $pct = 0;
            if ($ecart >= 7) {
                $pct = 100;
            } elseif ($ecart >= 3) {
                $pct = 50;
            }

            $remboursement = intdiv((int) $res['montant'] * $pct, 100);

            $upd = $pdo->prepare(
                'UPDATE reservations
                 SET statut = :statut,
                     date_annulation = :date_annul,
                     remboursement = :remb
                 WHERE id = :id'
            );
            $upd->execute([
                ':statut'      => 'annulee',
                ':date_annul'  => $dateJour,
                ':remb'        => $remboursement,
                ':id'          => $id,
            ]);

            $message = 'Annulation enregistrée (n° ' . $id . '). Remboursement : '
                . number_format($remboursement, 0, '', ' ') . ' Ar.';
            $type = 'succes';
        }
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => [],
        'dateJour'     => $dateJour,
    ]);
});
Flight::start();
