<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/inscription',function() use ($app) {
		$app->render('authentification/inscription');
	});

	$router->get('/', function() use ($app) {
		$app->render('authentification/login');
	});
	
}, [ SecurityHeadersMiddleware::class ]);