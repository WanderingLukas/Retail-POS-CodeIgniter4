<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


// 1. HOME AND ABOUT PAGES


// Protected pages
$routes->get('/', 'Pages::index', ['filter' => 'auth']);
$routes->get('about', 'Pages::about', ['filter' => 'auth']);



// 2. AUTHENTICATION


// Public login routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');



// 3. PROTECTED POS ROUTES

$routes->group('', ['filter' => 'auth'], static function ($routes) {


    // LOGOUT

    $routes->post('logout', 'AuthController::logout');



    // CUSTOMER MANAGEMENT

    $routes->group('customers', static function ($routes) {

        // Customer CRUD
        $routes->get('/', 'Customers::index');
        $routes->get('new', 'Customers::new');
        $routes->post('create', 'Customers::create');
        $routes->get('edit/(:num)', 'Customers::edit/$1');
        $routes->post('update/(:num)', 'Customers::update/$1');

        // Customer Archive and Restore
        $routes->get('archived', 'Customers::archived');
        $routes->post('archive/(:num)', 'Customers::archive/$1');
        $routes->post('restore/(:num)', 'Customers::restore/$1');

    });



    // STAFF MANAGEMENT - ADMIN ONLY

    $routes->group('users', ['filter' => 'admin'], static function ($routes) {

        // Staff CRUD
        $routes->get('/', 'Users::index');
        $routes->get('new', 'Users::new');
        $routes->post('create', 'Users::create');
        $routes->get('edit/(:num)', 'Users::edit/$1');
        $routes->post('update/(:num)', 'Users::update/$1');

        // Staff Archive and Restore
        $routes->get('archived', 'Users::archived');
        $routes->post('archive/(:num)', 'Users::archive/$1');
        $routes->post('restore/(:num)', 'Users::restore/$1');

    });



    // PRODUCT MANAGEMENT

    $routes->group('products', static function ($routes) {

        // Product CRUD
        $routes->get('/', 'Products::index');
        $routes->get('new', 'Products::new');
        $routes->post('create', 'Products::create');
        $routes->get('edit/(:num)', 'Products::edit/$1');
        $routes->post('update/(:num)', 'Products::update/$1');

        // Product Archive and Restore
        $routes->post('delete/(:num)', 'Products::delete/$1');
        $routes->get('archived', 'Products::archived');
        $routes->post('restore/(:num)', 'Products::restore/$1');

        // Printable Inventory Report
        $routes->get('report', 'Products::report');

    });



    // SALES MANAGEMENT

    $routes->group('sales', static function ($routes) {

        // Sales History and Checkout
        $routes->get('/', 'Sales::index');
        $routes->get('new', 'Sales::new');
        $routes->post('create', 'Sales::create');

        // Sales Receipt
        $routes->get('receipt/(:num)', 'Sales::receipt/$1');

        // Printable Sales Report
        $routes->get('report', 'Sales::report');

    });

});
