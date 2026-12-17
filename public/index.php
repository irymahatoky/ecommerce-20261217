<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';
require '../app/config/bootstrap.php';
require '../app/config/routes.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function
($pdo) {
 $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
Flight::route('/', function () {
Flight::render('home', ['titre' => 'Accueil']);
});

Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true);

Flight::start();