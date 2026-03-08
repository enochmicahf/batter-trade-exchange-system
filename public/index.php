<?php

require_once '../src/Router.php';

$router = new Router();

// Define routes
$router->add('/', '../templates/home.php');
$router->add('/register', '../templates/register.php');
$router->add('/login', '../templates/login.php');
$router->add('/logout', '../src/controllers/logout.php');
$router->add('/products/new', '../templates/new-product.php');
$router->add('/products', '../templates/products.php');
$router->add('/trades/propose', '../templates/propose-trade.php');
$router->add('/trades', '../templates/trades.php');

$router->add('/submit-complaint', '../templates/submit-complaint.php');
$router->add('/my-complaints', '../templates/my-complaints.php');
$router->add('/view-complaint', '../templates/view-complaint.php');
$router->add('/admin-dashboard', '../templates/admin-dashboard.php');
$router->add('/reports', '../templates/reports.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SERVER['REQUEST_URI'] === '/register') {
        require '../src/controllers/register.php';
        exit;
    }
    if ($_SERVER['REQUEST_URI'] === '/login') {
        require '../src/controllers/login.php';
        exit;
    }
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
    if ($_SERVER['REQUEST_URI'] === '/submit-complaint') {
        require '../src/controllers/submit_complaint.php';
        exit;
    }
    if ($_SERVER['REQUEST_URI'] === '/update-complaint') {
        require '../src/controllers/update_complaint.php';
        exit;
    }
    if ($_SERVER['REQUEST_URI'] === '/submit-feedback') {
        require '../src/controllers/submit_feedback.php';
        exit;
    }
}

// Dispatch the request
$request_uri = strtok($_SERVER['REQUEST_URI'], '?');
$router->dispatch($request_uri);