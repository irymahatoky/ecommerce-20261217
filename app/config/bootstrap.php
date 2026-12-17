
<?php

function page($vue, $donnees = [], $titre = 'Accueil') {

    Flight::render('partials/header', $donnees, 'header');

    Flight::render('partials/footer', $donnees, 'footer');

    Flight::render($vue, $donnees, 'contenu');

    Flight::render('layout', ['titre' => $titre]);
}
