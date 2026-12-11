<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->get('/', 'News::index');
$routes->get('/login', 'Auth::index');
$routes->post('/login', 'Auth::authenticate');
$routes->get('/logout', 'Auth::logout');
$routes->get('news/create', 'News::create');
$routes->post('news/store', 'News::store');
$routes->get('news/(:num)', 'News::show/$1');
$routes->get('news/(:num)/edit', 'News::edit/$1');
$routes->post('news/(:num)/update', 'News::update/$1');
$routes->get('news/(:num)/delete', 'News::confirmDelete/$1');
$routes->post('news/(:num)/delete', 'News::delete/$1');
$routes->get('/user/register', 'User::register');
$routes->post('/user/register', 'User::store');
$routes->get('user/login', 'User::login');
$routes->post('user/login', 'User::authenticate');
$routes->get('user/logout', 'User::logout');
