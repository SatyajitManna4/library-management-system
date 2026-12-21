<?php

use App\Controllers\LibraryController;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('signin','LibraryController::signin');

$routes->get('signup','LibraryController::signup');
