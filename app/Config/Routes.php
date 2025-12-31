<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Pages;
use App\Controllers\Home;
use App\Controllers\TodoController;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', [Home::class, 'index']);
$routes->resource('todos', ['controller' => TodoController::class]);
$routes->get('(:segment)', [Pages::class, 'view']);
