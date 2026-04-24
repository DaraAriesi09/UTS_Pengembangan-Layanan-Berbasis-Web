<?php

declare(strict_types=1);

// Bootstrap: mulai session dan load core
session_start();

require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../core/Database.php';

// ─────────────────────────────────────────
//  ROUTING
// ─────────────────────────────────────────
$router = new Router();

// Beranda
$router->get('/',               'HomeController',     'index');

// Menu
$router->get('/menu',           'MenuController',     'index');

// Keranjang
$router->get('/cart',           'CartController',     'index');
$router->get('/cart/add',       'CartController',     'add');
$router->post('/cart/update',   'CartController',     'update');
$router->get('/cart/remove',    'CartController',     'remove');
$router->get('/cart/clear',     'CartController',     'clear');

// Auth
$router->get('/login',          'AuthController',     'showLogin');
$router->post('/login',         'AuthController',     'processLogin');
$router->get('/logout',         'AuthController',     'logout');

// Checkout
$router->get('/checkout',       'CheckoutController', 'index');
$router->post('/checkout/process', 'CheckoutController', 'process');

// Dispatch
$router->dispatch();
