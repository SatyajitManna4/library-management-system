<?php

use App\Controllers\LibraryController;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AuthController::signin');
$routes->get('signin', 'AuthController::signin');
$routes->post('signin','AuthController::auth');

$routes->get('logout','AuthController::logout');

$routes->get('signup','AuthController::signup');
$routes->post('signup-post','AuthController::store');

$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('forgot-password', 'AuthController::sendResetLink');
$routes->get('reset-password/(:segment)', 'AuthController::resetPassword/$1');
$routes->post('reset-password', 'AuthController::updatePassword');


$routes->get('reader','ReaderController::reader');
$routes->get('reader-form','ReaderController::suggestion');
$routes->post('reader-form-submit','ReaderController::storeReader');

$routes->get('reader-status','ReaderController::checkStatus');

$routes->get('librarian','LibrarianController::librarian');
$routes->post('librarian-update/(:num)','LibrarianController::updateLibrarian/$1');




// $routes->post('','LibrarianController::');