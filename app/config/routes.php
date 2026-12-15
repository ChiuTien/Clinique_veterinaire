<?php

use app\controllers\authentification\AuthController;
use app\controllers\ConsultationController;
use app\controllers\WorkflowController;
use app\controllers\UtilisateurAdminController;
use app\controllers\CatalogueController;
use app\exceptions\WorkflowException;

use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AdministrateurMiddleware;
use app\middlewares\ConsultationMiddleware;
use app\middlewares\GestionnaireMiddleware;
use app\middlewares\UtilisateurMiddleware;
use app\middlewares\CliniqueMiddleware;
use app\middlewares\ReservationAccessMiddleware;
use app\utils\CsrfToken;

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
            $user = $controller->utilisateurConnecte();
            $app->redirect(
                (int) ($user['role'] ?? 0) === 1
                    ? '/dashboard'
                    : '/reservations'
            );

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

        CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
        $controller = new AuthController();
        $controller->deconnexionController();

        $app->redirect('/');

    })->addMiddleware(CliniqueMiddleware::class);

    $router->get('/dashboard', function() use ($app) {
        $from = $_GET['from'] ?? date('Y-m-01');
        $to = $_GET['to'] ?? date('Y-m-d');
        try {
            $workflow = new WorkflowController();
            $app->render('Dashboard', [
                'dashboard' => $workflow->dashboard($from, $to),
                'from' => $from,
                'to' => $to,
            ]);
        } catch (InvalidArgumentException $e) {
            Flight::response()->status(400);
            $app->render('Dashboard', [
                'dashboard' => ['stats' => [
                    'revenue_centimes' => 0,
                    'reservations_today' => 0,
                    'reservations_pending' => 0,
                    'consultations' => 0,
                    'invoices_pending' => 0,
                ], 'monthly' => [], 'reservations' => []],
                'from' => date('Y-m-01'),
                'to' => date('Y-m-d'),
                'erreur' => $e->getMessage(),
            ]);
        }
    })->addMiddleware(AdministrateurMiddleware::class);

    $router->get('/gestionnaire', function() use ($app) {
        $app->redirect('/reservations');
    })->addMiddleware(ConsultationMiddleware::class);


    $router->get('/utilisateur', function() use ($app) {
        $app->redirect('/reservations');
    })->addMiddleware(UtilisateurMiddleware::class);

    $router->get('/utilisateurs', function() use ($app) {
        $controller = new UtilisateurAdminController();
        $app->render('Gestionnaire', array_merge($controller->liste(), [
            'csrf' => CsrfToken::value(),
            'succes' => $_GET['succes'] ?? '',
        ]));
    })->addMiddleware(GestionnaireMiddleware::class);

    $router->post('/utilisateurs/@id/role', function($id) use ($app) {
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            $currentUser = (new AuthController())->utilisateurConnecte();
            (new UtilisateurAdminController())->changerRole(
                $id,
                Flight::request()->data['role_id'] ?? null,
                (int) $currentUser['id']
            );
            $app->redirect('/utilisateurs?succes=role');
        } catch (InvalidArgumentException | RuntimeException $e) {
            $databaseError = $e instanceof \PDOException;
            if ($databaseError) {
                error_log($e->getMessage());
            }
            Flight::response()->status($databaseError ? 500 : ($e->getCode() ?: 400));
            $app->render('Gestionnaire', array_merge(
                (new UtilisateurAdminController())->liste(),
                [
                    'csrf' => CsrfToken::value(),
                    'erreur' => $databaseError ? 'Impossible de modifier le compte.' : $e->getMessage(),
                ]
            ));
        }
    })->addMiddleware(AdministrateurMiddleware::class);

    $router->post('/utilisateurs/@id/supprimer', function($id) use ($app) {
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            $currentUser = (new AuthController())->utilisateurConnecte();
            $isAdmin = Flight::app()->get('currentUserRole') === 'Administrateur';
            (new UtilisateurAdminController())->supprimer($id, (int) $currentUser['id'], $isAdmin);
            $app->redirect('/utilisateurs?succes=suppression');
        } catch (InvalidArgumentException | RuntimeException $e) {
            $databaseError = $e instanceof \PDOException;
            if ($databaseError) {
                error_log($e->getMessage());
            }
            Flight::response()->status($databaseError ? 500 : ($e->getCode() ?: 400));
            $app->render('Gestionnaire', array_merge(
                (new UtilisateurAdminController())->liste(),
                [
                    'csrf' => CsrfToken::value(),
                    'erreur' => $databaseError ? 'Impossible de supprimer le compte.' : $e->getMessage(),
                ]
            ));
        }
    })->addMiddleware(GestionnaireMiddleware::class);

    // Liste des consultations
    $router->get('/consultations', function() use ($app) {

        $controller = new ConsultationController();

        $consultations = $controller->listeController();

        $app->render('consultation/ListeConsultation', [
            'consultations' => $consultations,
            'csrf' => CsrfToken::value(),
        ]);

    })->addMiddleware(ConsultationMiddleware::class);


    // Formulaire d'ajout
    $router->get('/consultations/create', function() use ($app) {

        $controller = new ConsultationController();
        $app->render(
            'consultation/FormConsultation',
            array_merge($controller->optionsFormulaireController(), [
                'csrf' => CsrfToken::value(),
            ])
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
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);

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
                ['erreur' => $e->getMessage(), 'consultation' => $donnees, 'csrf' => CsrfToken::value()]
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
                ['consultation' => $consultation, 'csrf' => CsrfToken::value()]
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
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);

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
                ['erreur' => $e->getMessage(), 'consultation' => $donnees, 'csrf' => CsrfToken::value()]
            ));
        }

    })->addMiddleware(ConsultationMiddleware::class);


    $router->post('/consultations/@id/delete', function($id) use ($app) {

        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);

            $controller = new ConsultationController();

            $controller->supprimerController($id);

            $app->redirect('/consultations');

        } catch (Exception $e) {

            Flight::response()->status($e->getCode() ?: 400);
            Flight::response()->write($e->getMessage());
        }

    })->addMiddleware(ConsultationMiddleware::class);

    $router->get('/reservations', function() use ($app) {
        $controller = new WorkflowController();
        $app->render('reservation/Liste', [
            'reservations' => $controller->reservations(),
            'isStaff' => $controller->estPersonnel(),
            'csrf' => CsrfToken::value(),
            'succes' => $_GET['succes'] ?? '',
        ]);
    })->addMiddleware(CliniqueMiddleware::class);

    $router->get('/reservations/create', function() use ($app) {
        $controller = new WorkflowController();
        $app->render('reservation/Form', array_merge(
            $controller->optionsReservation(),
            ['csrf' => CsrfToken::value()]
        ));
    })->addMiddleware(ReservationAccessMiddleware::class);

    $router->post('/reservations', function() use ($app) {
        $controller = new WorkflowController();
        $data = Flight::request()->data;
        $reservationForm = [];
        foreach ([
            'animal_id',
            'veterinaire_id',
            'date',
            'motif',
            'proprietaire_nom',
            'proprietaire_telephone',
            'animal_nom',
            'animal_categorie',
        ] as $field) {
            $reservationForm[$field] = is_string($data[$field] ?? null)
                ? $data[$field]
                : '';
        }
        try {
            CsrfToken::validate($data['_csrf'] ?? null);
            $controller->ajouterReservation(
                $data['animal_id'] ?? null,
                $data['veterinaire_id'] ?? null,
                $data['date'] ?? null,
                $data['motif'] ?? null,
                $data['proprietaire_nom'] ?? null,
                $data['proprietaire_telephone'] ?? null,
                $data['animal_nom'] ?? null,
                $data['animal_categorie'] ?? null
            );
            $app->redirect(
                $controller->estInvite()
                    ? '/reservations/confirmation'
                    : '/reservations?succes=reservation'
            );
        } catch (InvalidArgumentException | WorkflowException $e) {
            Flight::response()->status($e->getCode() ?: 400);
            $app->render('reservation/Form', array_merge(
                $controller->optionsReservation(),
                [
                    'csrf' => CsrfToken::value(),
                    'erreur' => $e->getMessage(),
                    'reservation' => $reservationForm,
                ]
            ));
        }
    })->addMiddleware(ReservationAccessMiddleware::class);

    $router->get('/reservations/confirmation', function() use ($app) {
        $app->render('reservation/Confirmation');
    });

    $router->get('/mes-animaux', function() use ($app) {
        $controller = new WorkflowController();
        $app->render('reservation/Animaux', [
            'animaux' => $controller->mesAnimaux(),
            'csrf' => CsrfToken::value(),
            'succes' => isset($_GET['succes']),
        ]);
    })->addMiddleware(UtilisateurMiddleware::class);

    $router->post('/mes-animaux', function() use ($app) {
        $controller = new WorkflowController();
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            $data = Flight::request()->data;
            $controller->ajouterAnimal($data['nom'] ?? null, $data['categorie'] ?? null);
            $app->redirect('/mes-animaux?succes=1');
        } catch (InvalidArgumentException | WorkflowException $e) {
            Flight::response()->status($e->getCode() ?: 400);
            $app->render('reservation/Animaux', [
                'animaux' => $controller->mesAnimaux(),
                'csrf' => CsrfToken::value(),
                'erreur' => $e->getMessage(),
            ]);
        }
    })->addMiddleware(UtilisateurMiddleware::class);

    $router->post('/mes-animaux/@id', function($id) use ($app) {
        $controller = new WorkflowController();
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            $data = Flight::request()->data;
            $controller->modifierAnimal($id, $data['nom'] ?? null, $data['categorie'] ?? null);
            $app->redirect('/mes-animaux?succes=1');
        } catch (InvalidArgumentException | WorkflowException $e) {
            Flight::response()->status($e->getCode() ?: 400);
            $app->render('reservation/Animaux', [
                'animaux' => $controller->mesAnimaux(),
                'csrf' => CsrfToken::value(),
                'erreur' => $e->getMessage(),
            ]);
        }
    })->addMiddleware(UtilisateurMiddleware::class);

    $router->post('/mes-animaux/@id/delete', function($id) use ($app) {
        $controller = new WorkflowController();
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            $controller->supprimerAnimal($id);
            $app->redirect('/mes-animaux?succes=1');
        } catch (InvalidArgumentException | WorkflowException $e) {
            Flight::response()->status($e->getCode() ?: 400);
            $app->render('reservation/Animaux', [
                'animaux' => $controller->mesAnimaux(),
                'csrf' => CsrfToken::value(),
                'erreur' => $e->getMessage(),
            ]);
        }
    })->addMiddleware(UtilisateurMiddleware::class);

    $router->post('/reservations/@id/confirmer', function($id) use ($app) {
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            (new WorkflowController())->confirmerReservation($id, 'confirmee');
            $app->redirect('/reservations?succes=confirmation');
        } catch (InvalidArgumentException | WorkflowException $e) {
            Flight::response()->status($e->getCode() ?: 400);
            $controller = new WorkflowController();
            $app->render('reservation/Liste', [
                'reservations' => $controller->reservations(),
                'isStaff' => true,
                'csrf' => CsrfToken::value(),
                'erreur' => $e->getMessage(),
            ]);
        }
    })->addMiddleware(ConsultationMiddleware::class);

    $router->post('/reservations/@id/refuser', function($id) use ($app) {
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            (new WorkflowController())->confirmerReservation($id, 'annulee');
            $app->redirect('/reservations?succes=annulation');
        } catch (InvalidArgumentException | WorkflowException $e) {
            Flight::response()->status($e->getCode() ?: 400);
            $controller = new WorkflowController();
            $app->render('reservation/Liste', [
                'reservations' => $controller->reservations(),
                'isStaff' => true,
                'csrf' => CsrfToken::value(),
                'erreur' => $e->getMessage(),
            ]);
        }
    })->addMiddleware(ConsultationMiddleware::class);

    $router->post('/reservations/@id/annuler', function($id) use ($app) {
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            (new WorkflowController())->annulerReservation($id);
            $app->redirect('/reservations?succes=annulation');
        } catch (InvalidArgumentException | WorkflowException $e) {
            Flight::response()->status($e->getCode() ?: 400);
            $controller = new WorkflowController();
            $app->render('reservation/Liste', [
                'reservations' => $controller->reservations(),
                'isStaff' => $controller->estPersonnel(),
                'csrf' => CsrfToken::value(),
                'erreur' => $e->getMessage(),
            ]);
        }
    })->addMiddleware(CliniqueMiddleware::class);

    $router->get('/reservations/@id/consultation', function($id) use ($app) {
        $controller = new WorkflowController();
        $app->render('consultation/DepuisReservation', [
            'reservation' => $controller->reservation($id),
            'csrf' => CsrfToken::value(),
        ]);
    })->addMiddleware(ConsultationMiddleware::class);

    $router->post('/reservations/@id/consultation', function($id) use ($app) {
        $controller = new WorkflowController();
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            $data = Flight::request()->data;
            $consultationId = $controller->enregistrerConsultation(
                $id,
                $data['diagnostic'] ?? null,
                $data['notes'] ?? ''
            );
            $app->redirect('/consultations/' . $consultationId . '/suivi');
        } catch (InvalidArgumentException | WorkflowException $e) {
            Flight::response()->status($e->getCode() ?: 400);
            $app->render('consultation/DepuisReservation', [
                'reservation' => $controller->reservation($id),
                'csrf' => CsrfToken::value(),
                'erreur' => $e->getMessage(),
            ]);
        }
    })->addMiddleware(ConsultationMiddleware::class);

    $router->get('/consultations/@id/suivi', function($id) use ($app) {
        $app->render('consultation/Suivi', [
            'consultation' => (new WorkflowController())->consultation($id),
            'csrf' => CsrfToken::value(),
        ]);
    })->addMiddleware(ConsultationMiddleware::class);

    $router->post('/consultations/@id/traitements', function($id) use ($app) {
        $controller = new WorkflowController();
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            $data = Flight::request()->data;
            $controller->ajouterTraitement(
                $id,
                $data['description'] ?? null,
                $data['prix'] ?? null
            );
            $app->redirect('/consultations/' . (int) $id . '/suivi');
        } catch (InvalidArgumentException | WorkflowException $e) {
            Flight::response()->status($e->getCode() ?: 400);
            $app->render('consultation/Suivi', [
                'consultation' => $controller->consultation($id),
                'csrf' => CsrfToken::value(),
                'erreur' => $e->getMessage(),
            ]);
        }
    })->addMiddleware(ConsultationMiddleware::class);

    $router->post('/consultations/@id/facture', function($id) use ($app) {
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            $invoiceId = (new WorkflowController())->creerFacture($id);
            $app->redirect('/factures/' . $invoiceId);
        } catch (InvalidArgumentException | WorkflowException $e) {
            Flight::response()->status($e->getCode() ?: 400);
            $controller = new WorkflowController();
            $app->render('consultation/Suivi', [
                'consultation' => $controller->consultation($id),
                'csrf' => CsrfToken::value(),
                'erreur' => $e->getMessage(),
            ]);
        }
    })->addMiddleware(ConsultationMiddleware::class);

    $router->get('/factures', function() use ($app) {
        $controller = new WorkflowController();
        $app->render('facture/Liste', [
            'factures' => $controller->factures(),
            'isStaff' => $controller->estPersonnel(),
        ]);
    })->addMiddleware(CliniqueMiddleware::class);

    $router->get('/factures/@id', function($id) use ($app) {
        $controller = new WorkflowController();
        $app->render('facture/Detail', [
            'facture' => $controller->facture($id),
            'isStaff' => $controller->estPersonnel(),
            'csrf' => CsrfToken::value(),
        ]);
    })->addMiddleware(CliniqueMiddleware::class);

    $router->post('/factures/@id/confirmer-paiement', function($id) use ($app) {
        try {
            CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
            $data = Flight::request()->data;
            (new WorkflowController())->confirmerPaiement(
                $id,
                $data['mode'] ?? null,
                $data['reference'] ?? ''
            );
            $app->redirect('/factures/' . (int) $id . '?succes=paiement');
        } catch (InvalidArgumentException | WorkflowException $e) {
            Flight::response()->status($e->getCode() ?: 400);
            $controller = new WorkflowController();
            $app->render('facture/Detail', [
                'facture' => $controller->facture($id),
                'isStaff' => $controller->estPersonnel(),
                'csrf' => CsrfToken::value(),
                'erreur' => $e->getMessage(),
            ]);
        }
    })->addMiddleware(ConsultationMiddleware::class);

    foreach (['animaux', 'proprietaires', 'veterinaires'] as $type) {
        $router->get('/' . $type, function() use ($app, $type) {
            $app->render('catalogue/Liste', array_merge(
                (new CatalogueController())->page($type),
                ['csrf' => CsrfToken::value(), 'succes' => isset($_GET['succes'])]
            ));
        })->addMiddleware(ConsultationMiddleware::class);

        $router->get('/' . $type . '/create', function() use ($app, $type) {
            $app->render('catalogue/Form', array_merge(
                (new CatalogueController())->page($type),
                ['csrf' => CsrfToken::value()]
            ));
        })->addMiddleware(ConsultationMiddleware::class);

        $router->post('/' . $type, function() use ($app, $type) {
            $controller = new CatalogueController();
            try {
                CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
                $controller->enregistrer($type, Flight::request()->data->getData());
                $app->redirect('/' . $type . '?succes=1');
            } catch (InvalidArgumentException | RuntimeException $e) {
                $status = $e instanceof \PDOException ? 500 : ($e->getCode() ?: 400);
                if ($e instanceof \PDOException) {
                    error_log($e->getMessage());
                }
                Flight::response()->status($status);
                $data = $controller->page($type);
                $app->render('catalogue/Form', array_merge($data, [
                    'csrf' => CsrfToken::value(),
                    'erreur' => $e instanceof \PDOException
                        ? 'Impossible d’enregistrer cet élément.'
                        : $e->getMessage(),
                ]));
            }
        })->addMiddleware(ConsultationMiddleware::class);

        $router->get('/' . $type . '/@id/edit', function($id) use ($app, $type) {
            $app->render('catalogue/Form', array_merge(
                (new CatalogueController())->page($type, $id),
                ['csrf' => CsrfToken::value()]
            ));
        })->addMiddleware(ConsultationMiddleware::class);

        $router->post('/' . $type . '/@id', function($id) use ($app, $type) {
            $controller = new CatalogueController();
            try {
                CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
                $controller->enregistrer($type, Flight::request()->data->getData(), $id);
                $app->redirect('/' . $type . '?succes=1');
            } catch (InvalidArgumentException | RuntimeException $e) {
                $status = $e instanceof \PDOException ? 500 : ($e->getCode() ?: 400);
                if ($e instanceof \PDOException) {
                    error_log($e->getMessage());
                }
                Flight::response()->status($status);
                $data = $controller->page($type, $id);
                $app->render('catalogue/Form', array_merge($data, [
                    'csrf' => CsrfToken::value(),
                    'erreur' => $e instanceof \PDOException
                        ? 'Impossible de modifier cet élément.'
                        : $e->getMessage(),
                ]));
            }
        })->addMiddleware(ConsultationMiddleware::class);

        $router->post('/' . $type . '/@id/delete', function($id) use ($app, $type) {
            try {
                CsrfToken::validate(Flight::request()->data['_csrf'] ?? null);
                (new CatalogueController())->supprimer($type, $id);
                $app->redirect('/' . $type . '?succes=1');
            } catch (InvalidArgumentException | RuntimeException $e) {
                $status = $e instanceof \PDOException ? 409 : ($e->getCode() ?: 400);
                if ($e instanceof \PDOException) {
                    error_log($e->getMessage());
                }
                Flight::response()->status($status);
                $app->render('catalogue/Liste', array_merge(
                    (new CatalogueController())->page($type),
                    [
                        'csrf' => CsrfToken::value(),
                        'erreur' => $e instanceof \PDOException
                            ? 'Impossible de supprimer cet élément car il est encore utilisé.'
                            : $e->getMessage(),
                    ]
                ));
            }
        })->addMiddleware(ConsultationMiddleware::class);
    }

}, [SecurityHeadersMiddleware::class]);