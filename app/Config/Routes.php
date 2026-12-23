<?php

use App\Controllers\LibraryController;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AuthController::signin');
$routes->post('signin','AuthController::auth');

$routes->get('signup','AuthController::signup');
$routes->post('signup-post','AuthController::store');

$routes->get('reader','ReaderController::reader');
$routes->get('reader-form','ReaderController::suggestion');

$routes->get('librarian','LibrarianController::librarian');
