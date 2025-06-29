<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/registrar', 'Registrar::index');
$routes->get('/login', 'Login::index');
$routes->get('/adopcion', 'Adopcion::index');
$routes->get('/eventos', 'Eventos::index');
$routes->get('/refugio', 'Refugio::index');
$routes->get('/afiliados', 'Afiliados::index');
$routes->get('/donaciones', 'Donaciones::index');
$routes->get('/contactanos', 'Contactanos::index');
$routes->get('/afiliados', 'Afiliados::index');
$routes->get('/donaciones', 'Donaciones::index');
$routes->get('/contacto', 'Contacto::index');



