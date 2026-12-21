<?php

use App\Controllers\LibraryController;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('signin','AuthController::signin');

$routes->get('signup','AuthController::signup');
$routes->post('signup/post','AuthController::store');

$routes->get('reader','ReaderCotroller::reader');

$routes->get('librarian','LibrarianController::librarian');
