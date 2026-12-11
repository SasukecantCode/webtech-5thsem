<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'News::index');
$routes->get('categories', 'News::categories');
$routes->get('search', 'News::search');
$routes->get('article/(:num)', 'News::show/$1');

$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->match(['get', 'post'], 'signup', 'Auth::signup');
$routes->get('logout', 'Auth::logout');

$routes->get('admin', 'Admin::index');
$routes->match(['get', 'post'], 'admin/new', 'Admin::form');
$routes->match(['get', 'post'], 'admin/edit/(:num)', 'Admin::form/$1');
$routes->post('admin/delete/(:num)', 'Admin::delete/$1');
