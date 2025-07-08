<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/registrar', 'Registrar::index');
$routes->post('/registrar/guardar', 'Registrar::guardar');
$routes->get('/login', 'Login::index');
$routes-> post('/login/acceder','Login::acceder');
$routes->get('/adopcion', 'Adopcion::index');
$routes->get('/eventos', 'Eventos::index');
$routes->get('/refugio', 'Refugio::index');
$routes->get('/afiliados', 'Afiliados::index');
$routes->get('/donaciones', 'Donaciones::index');
$routes->get('/contactanos', 'Contactanos::index');
$routes->get('/afiliados', 'Afiliados::index');
$routes->get('/contacto', 'Contacto::index');
$routes->get('/Usuario/crear', 'Usuario::crear');
$routes->get('/Usuario/editar/(:num)', 'Usuario::editar/$1');
$routes->get('/usuarios', 'Usuario::index');;
$routes->post('/usuarios/guardar', 'Usuario::guardar');
$routes->post('/usuarios/actualizar/(:num)', 'Usuario::actualizar/$1');
$routes->get('/usuarios/eliminar/(:num)', 'Usuario::eliminar/$1');
$routes->get('/usuarios/exportarExcel', 'Usuario::exportarExcel');
$routes-> get('/logout','Login::salir');
$routes->get('/pagina-construccion', 'PaginaConstruccion::index');
$routes->get('mascota/(:num)', 'Adopcion::detalle/$1');
$routes->get('/adoptar/(:num)', 'Adopcion::procesarAdopcion/$1');
$routes->get('formulario-adopcion/(:num)', 'FormularioAdopcion::index/$1');
$routes->post('/formulario-adopcion/guardar', 'FormularioAdopcion::guardar');

