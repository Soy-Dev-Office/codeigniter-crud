<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get("/", "Home::index");
$routes->post("card/store", "Home::store");
$routes->get("card/edit/(:num)", "Home::edit/$1");
$routes->post("card/update/(:num)", "Home::update/$1");
$routes->get("card/delete/(:num)", "Home::delete/$1");