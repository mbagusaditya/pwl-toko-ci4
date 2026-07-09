<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get("/", "HomeController::index", [
    "filter" => "auth",
]);

$routes->get("/auth/login", "Auth\LoginController::index", ["as" => "login"]);
$routes->post("/auth/login", "Auth\LoginController::store");

$routes->get("/auth/logout", "Auth\LogoutController::index");

$routes->get("/products", "ProductController::index");

$routes->get("/keranjang", "CartController::index");

$routes->get("/products/create", "Admin\ProductController::create");
$routes->post("/products", "Admin\ProductController::store");
$routes->get("/products/(:num)/edit", "Admin\ProductController::edit/$1");
$routes->put("/products/(:num)", "Admin\ProductController::update/$1");
$routes->delete("/products/(:num)", "Admin\ProductController::destroy/$1");

$routes->post("/keranjang", "CartController::store");
$routes->put("/keranjang/(:any)", 'CartController::update/$1');
$routes->delete("/keranjang/(:any)", 'CartController::destroy/$1');

$routes->delete("/keranjang", "CartController::clear");

$routes->get("/checkout", "CheckoutController::index");
$routes->post("/checkout", "CheckoutController::store");

$routes->get("ajax/destinations", "DestinationController::destinations", [
    "filter" => "auth",
]);
$routes->get("ajax/costs", "DestinationController::costs", [
    "filter" => "auth",
]);

$routes->get("/session/clear", function () {
    session()->remove("cart");
});

$routes->get('/info', function () {
    phpinfo();
});
