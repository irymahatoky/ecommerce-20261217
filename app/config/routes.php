<?php

use App\Models\Categorie;

Flight::route('GET /', function() {

    $cats = (new categorie(Flight::db()))->findAllCategorie();

    page('home', ['categories' => $cats], 'Accueil');

});

Flight::route('/products', function() {

    page('products', [], 'Produits');

});

Flight::route('/contact', function() {

    page('contact', [], 'Contact');
});