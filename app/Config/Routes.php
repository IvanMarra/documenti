<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('posts-view', 'PostViewer::index');
$routes->get('articles', 'Articles::index');
$routes->get('articles/(:any)', 'Articles::show/$1');
