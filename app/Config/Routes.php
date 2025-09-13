<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


$routes->get('/register', 'Auth::register');
$routes->post('/store', 'Auth::store');

$routes->get('/login', 'Auth::login');
$routes->post('/check', 'Auth::check');

$routes->group('', ['filter' => 'jwt'], function ($routes) {
    $routes->get('/dashboard', 'Auth::dashboard');
    $routes->get('/logout', 'Auth::logout');
});
$routes->post('api/register', 'AuthApi::register');
$routes->post('api/login', 'AuthApi::login');
$routes->get('api/profile', 'AuthApi::profile'); // protected
