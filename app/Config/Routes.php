<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Website Homepage
$routes->get('/', 'Website\Home::index');
