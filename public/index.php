<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use app\models\DisponibiliteModel;
use app\models\DelaiModel;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});



// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    // 1.recup $donnees
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';
    $menu = $donnees['menu'] ?? '';
    $couvert = $donnees['couverts'] ?? '';
    $premierJour = $donnees['date_debut'] ?? '';
    $dernierJour = $donnees['date_fin'] ?? '';
    $dateDuJour = $donnees['date_jour'] ?? ''; // date de reservation
    $montant = 0;

    $montant = 0;
    $statut = 'confirmee';
    $verifR1 = false;
    $verifR2 = false;
    $verifR3 = false;
    $verifR4 = false;
    $message = 'Verifier que vous avez entrer les bonnes valeurs';
    // ... contrôles, enregistrement ...
    $model = new DisponibiliteModel($pdo);
    $modelDelai = new DelaiModel($pdo);
    $verifR1 = $model->validationR1($client, $couvert, $menu);
    if($verifR1){
        $verifR2 = $model->verifierDates($premierJour, $dernierJour);
    }
    if($verifR2){
        $verifR3 = $modelDelai->verifierDelai($dateDuJour, $premierJour);
    }
    if($verifR3){
        $verifR4 = $model->verifierDisponibilite($couvert, $premierJour, $dernierJour);
    }

    if($verifR4){
        // 3. enregistrement 
        $sql = "INSERT INTO reservations(client, menu, couverts, date_debut, date_fin, date_reservation, montant, statut)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([ $client, $menu, $couvert, $premierJour, $dernierJour, $dateDuJour, $montant, $statut]);
        $message = 'Réservation enregistrée avec succès.';
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);


});

Flight::start();
