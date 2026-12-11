<?php

use app\controllers\authentification\AuthController;

use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AdministrateurMiddleware;
use app\middlewares\GestionnaireMiddleware;
use app\middlewares\UtilisateurMiddleware;

use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function(Router $router) use ($app) {

	$router->get('/accueil' , function() use ($app){
		$app->render('visiteur/accueil');
	});
    $router->get('/', function() use ($app) {
        $app->render('authentification/login');
    });

    $router->get('/inscription', function() use ($app) {
        $app->render('authentification/inscription');
    });

    $router->post('/inscription', function() use ($app) {

        $log = Flight::request()->data['log'] ?? '';
        $mdp = Flight::request()->data['mdp'] ?? '';
        $mail = Flight::request()->data['mail'] ?? '';

        try {
            $controller = new AuthController();
            $controller->inscriptionController($log, $mdp, $mail);

            $app->redirect('/');

        } catch(Exception $e) {

            Flight::response()->status($e->getCode() ?: 400);

            $app->render('authentification/inscription', [
                'erreur' => $e->getMessage(),
                'log' => $log,
                'mail' => $mail
            ]);
        }
    });

    $router->post('/login', function() use ($app) {

        $login = Flight::request()->data['username'] ?? '';
        $password = Flight::request()->data['password'] ?? '';

        try {
            $controller = new AuthController();
            $controller->loginController($login, $password);

            $app->redirect('/accueil');

        } catch(Exception $e) {

            Flight::response()->status($e->getCode() ?: 400);

            $app->render('authentification/login', [
                'erreur' => $e->getMessage(),
                'username' => $login
            ]);
        }
    });

    $router->get('/reinitialisationMdp', function() use ($app) {
        $app->render('authentification/reinitialisationMdp');
    });

    $router->post('/reinitialisationMdp', function() use ($app) {

        $login = Flight::request()->data['login'] ?? '';
        $mail = Flight::request()->data['mail'] ?? '';
        $ancienMdp = Flight::request()->data['ancienMdp'] ?? '';
        $mdp = Flight::request()->data['mdp'] ?? '';

        try {
            $controller = new AuthController();

            $controller->reinitialisationController(
                $login,
                $mail,
                $ancienMdp,
                $mdp
            );

            $app->redirect('/accueil');

        } catch(Exception $e) {

            Flight::response()->status($e->getCode() ?: 400);

            $app->render('authentification/reinitialisationMdp', [
                'erreur' => $e->getMessage(),
                'login' => $login,
                'mail' => $mail
            ]);
        }
    });

    $router->post('/logout', function() use ($app) {

        $controller = new AuthController();
        $controller->deconnexionController();

        $app->redirect('/');

    })->addMiddleware([
        AdministrateurMiddleware::class,
        // Attention : voir remarque ci-dessous
    ]);

    $router->get('/dashboard', function() use ($app) {
        $app->render('Dashboard');
    })->addMiddleware(AdministrateurMiddleware::class);

    $router->get('/gestionnaire', function() use ($app) {
        $app->render('Gestionnaire');
    })->addMiddleware(GestionnaireMiddleware::class);


    $router->get('/utilisateur', function() use ($app) {
        $app->render('Utilisateur');
    })->addMiddleware(UtilisateurMiddleware::class);


}, [SecurityHeadersMiddleware::class]);