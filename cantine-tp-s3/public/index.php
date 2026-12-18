<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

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
    $couverts  = (int) ($_POST['couverts'] ?? 0);
    $dateDebut = $_POST['date_debut'] ?? '';
    $dateFin   = $_POST['date_fin'] ?? '';
    $dateJour  = $_POST['date_jour'] ?? '2026-03-02';

    $stmt = $pdo->prepare(
        'INSERT INTO reservations
         (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, remboursement)
         VALUES
         (:client, :menu, :couverts, :debut, :fin, 0, :statut, :date_res, 0)'
    );
    $stmt->execute([
        ':client'   => $client,
        ':menu'     => $menu,
        ':couverts' => $couverts,
        ':debut'    => $dateDebut,
        ':fin'      => $dateFin,
        ':statut'   => 'confirmee',
        ':date_res' => $dateJour,
    ]);

    $message = 'Réservation enregistrée (n° ' . $pdo->lastInsertId() . ').';
    $type    = 'succes';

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
