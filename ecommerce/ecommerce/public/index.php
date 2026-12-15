<?php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page($vue, $donnees = [], $titre = 'Boutique') {
    $categories = []; // sera rempli a l'etape 1 avec liste_categories()
    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

Flight::route('/', function () {
    page('home', [], 'Accueil');
});


Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) { Flight::notFound(); return; }
    page('fiche', ['produit' => $produit, 'titre' => $produit['nom']]);
});



Flight::start();
