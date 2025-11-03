<?php

require_once '../src/Router.php';
require_once '../src/controllers/UserController.php';

$router = new Router();
$userController = new UserController();

// Define routes
$router->add('/', '../templates/home.php');
$router->add('/logout', '../src/controllers/logout.php');
$router->add('/products/new', '../templates/new-product.php');
$router->add('/products', '../templates/products.php');
$router->add('/trades/propose', '../templates/propose-trade.php');
$router->add('/trades', '../templates/trades.php');

$request_uri = strtok($_SERVER['REQUEST_URI'], '?');

// Handle user controller routes
if ($request_uri === '/register') {
    $userController->register();
    exit;
}
if ($request_uri === '/login') {
    $userController->login();
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SERVER['REQUEST_URI'] === '/products/new') {
        require '../src/controllers/create_product.php';
        exit;
    }
    if (strtok($_SERVER['REQUEST_URI'], '?') === '/trades/propose') {
        require '../src/controllers/propose_trade.php';
        exit;
    }
    if ($_SERVER['REQUEST_URI'] === '/trades/action') {
        require '../src/controllers/trade_action.php';
        exit;
    }
}

// Dispatch the request
$router->dispatch($request_uri);
