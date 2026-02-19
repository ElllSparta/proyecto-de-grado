<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rutas públicas / principales
$routes->get('/', 'Home::index');
$routes->get('/prueba', 'Prueba::index');

// Páginas informativas / estáticas
$routes->get('/inicio', 'Inicio::index');
$routes->get('/creacion', 'Home::creacion');

// Interfaz (panel SPA local)
$routes->get('/interfaz', 'Home::interfaz');

// Registro de usuarios
$routes->get('/registro', 'Registro::index');
$routes->post('/registro/guardar', 'Registro::guardar');

// Aliases históricos / compatibilidad de URLs públicas
// Algunas instalaciones usan `/registrar` o `/inicioseccion` en lugar de `/registro` o `/login`.
// Añadimos rutas GET para evitar 404 cuando el usuario usa esas rutas.
$routes->get('/registrar', 'Registro::index');

// Autenticación
$routes->get('/login', 'AuthController::loginForm');
$routes->get('/inicioseccion', 'AuthController::loginForm');
$routes->post('/inicioseccion/autenticar', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');
$routes->post('/registrar', 'AuthController::registrar');

// Planillas: punto único para login/panel (el controller decide si muestra login o panel)
$routes->get('/planillas', 'Planillas::index');
$routes->get('/planillas/salir', 'Planillas::salir');

// API para autenticación usada por la vista `interfaz`
$routes->post('/api/login', 'AuthController::loginAjax');
$routes->get('/api/whoami', 'AuthController::whoami');
$routes->post('/api/logout', 'AuthController::logoutAjax');
// ping para comprobar conectividad desde el cliente
$routes->get('/api/ping', 'AuthController::ping');

// Rutas consolidadas: root, inicio, creacion, interfaz, registro, auth y planillas


