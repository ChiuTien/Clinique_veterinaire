<?php

use app\controllers\authentification\AuthController;
use app\controllers\ConsultationController;

use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AdministrateurMiddleware;
use app\middlewares\ConsultationMiddleware;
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

    // Liste des consultations
    $router->get('/consultations', function() use ($app) {

        $controller = new ConsultationController();

        $consultations = $controller->listeController();

        $app->render('consultation/ListeConsultation', [
            'consultations' => $consultations
        ]);

    })->addMiddleware(AdministrateurMiddleware::class);


    // Formulaire d'ajout
    $router->get('/consultations/create', function() use ($app) {

        $controller = new ConsultationController();
        $app->render(
            'consultation/FormConsultation',
            $controller->optionsFormulaireController()
        );

    })->addMiddleware(ConsultationMiddleware::class);


    // Enregistrement d'une consultation
    $router->post('/consultations', function() use ($app) {

        $donnees = [
            'consultation_date' => Flight::request()->data['consultation_date'] ?? '',
            'veterinaire_id' => Flight::request()->data['veterinaire_id'] ?? '',
            'animal_id' => Flight::request()->data['animal_id'] ?? '',
            'motif' => Flight::request()->data['motif'] ?? '',
        ];

        try {

            $controller = new ConsultationController();

            $controller->ajouterController(
                $donnees['consultation_date'],
                $donnees['veterinaire_id'],
                $donnees['animal_id'],
                $donnees['motif']
            );

            $app->redirect('/consultations');

        } catch (Exception $e) {

            Flight::response()->status($e->getCode() ?: 400);

            $controller = new ConsultationController();
            $app->render('consultation/FormConsultation', array_merge(
                $controller->optionsFormulaireController(),
                ['erreur' => $e->getMessage(), 'consultation' => $donnees]
            ));
        }

    })->addMiddleware(ConsultationMiddleware::class);


    // Détails d'une consultation
    $router->get('/consultations/@id', function($id) use ($app) {

        $controller = new ConsultationController();

        try {

            $consultation = $controller->detailController($id);

            Flight::json($consultation);

        } catch (Exception $e) {

            Flight::response()->status($e->getCode() ?: 400);
            Flight::response()->write($e->getMessage());
        }

    })->addMiddleware(ConsultationMiddleware::class);


    // Formulaire de modification
    $router->get('/consultations/@id/edit', function($id) use ($app) {

        $controller = new ConsultationController();

        try {

            $consultation = $controller->detailController($id);
            $app->render('consultation/FormConsultation', array_merge(
                $controller->optionsFormulaireController(),
                ['consultation' => $consultation]
            ));

        } catch (Exception $e) {

            Flight::response()->status($e->getCode() ?: 400);
            Flight::response()->write($e->getMessage());
        }

    })->addMiddleware(ConsultationMiddleware::class);


    // Modification d'une consultation
    $router->post('/consultations/@id', function($id) use ($app) {

        $donnees = [
            'consultation_id' => $id,
            'consultation_date' => Flight::request()->data['consultation_date'] ?? '',
            'veterinaire_id' => Flight::request()->data['veterinaire_id'] ?? '',
            'animal_id' => Flight::request()->data['animal_id'] ?? '',
            'motif' => Flight::request()->data['motif'] ?? '',
        ];

        try {

            $controller = new ConsultationController();

            $controller->modifierController(
                $id,
                $donnees['consultation_date'],
                $donnees['veterinaire_id'],
                $donnees['animal_id'],
                $donnees['motif']
            );

            $app->redirect('/consultations');

        } catch (Exception $e) {

            Flight::response()->status($e->getCode() ?: 400);
            $controller = new ConsultationController();
            $app->render('consultation/FormConsultation', array_merge(
                $controller->optionsFormulaireController(),
                ['erreur' => $e->getMessage(), 'consultation' => $donnees]
            ));
        }

    })->addMiddleware(ConsultationMiddleware::class);


    $router->post('/consultations/@id/delete', function($id) use ($app) {

        try {

            $controller = new ConsultationController();

            $controller->supprimerController($id);

            $app->redirect('/consultations');

        } catch (Exception $e) {

            Flight::response()->status($e->getCode() ?: 400);
            Flight::response()->write($e->getMessage());
        }

    })->addMiddleware(ConsultationMiddleware::class);


}, [SecurityHeadersMiddleware::class]);