<?php

use App\Models\Categorie;
use App\Models\Produits;

Flight::route('GET /', function () {
    $produits = new Produits(Flight::db());
    $cats = (new Categorie(Flight::db()))->findAllCategorie();

    foreach ($cats as &$cat) {
        $cat['produits'] = $produits->derniers_produits((int) $cat['id'], 3);
    }
    unset($cat);

    page('home', ['categories' => $cats], 'Accueil');
});

Flight::route('GET /produits', function () {
    $produits = new Produits(Flight::db());
    $cats     = new Categorie(Flight::db());
    page('produits', [
        'produits'   => $produits->tous_les_produits(),
        'categories' => $cats->findAllCategorie(),
        'active'     => null,
    ], 'Produits');
});

Flight::route('GET /categorie/@id:[0-9]+', function ($id) {
    $produits = new Produits(Flight::db());
    $cats     = new Categorie(Flight::db());
    page('produits', [
        'produits'   => $produits->produits_par_categorie((int) $id),
        'categories' => $cats->findAllCategorie(),
        'active'     => (int) $id,
    ], 'Produits');
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
 $modele  = new Produits(Flight::db());
 $categorie = new Categorie(Flight::db());

 $produit = $modele->fiche_produits((int) $id);
 $autres = $modele->produits_similaires($id, $produit['categorie_id'], 3);
 $cats = $categorie->findAllCategorie();

 if (!$produit) { Flight::notFound(); return; }

 page('fiche', ['produit' => $produit, 'categories' => $cats,  'autres' => $autres], $produit['nom']);
});