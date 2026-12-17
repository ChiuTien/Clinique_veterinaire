<?php

use app\api\Reponse;
use app\controllers\AnimalController;
use app\controllers\ConsultationController;
use app\controllers\ProprietaireController;
use app\controllers\UtilisateurAdminController;
use app\controllers\VeterinaireController;
use app\controllers\WorkflowController;
use app\controllers\authentification\AuthController;
use app\exceptions\WorkflowException;
use app\middlewares\SecurityHeadersMiddleware;
use app\models\authentification\UtilisateurModel;
use app\models\role\RoleModel;
use app\services\authentification\AuthService;
use app\utils\CsrfToken;
use flight\net\Router;

/**
 * @var Router $router
 */

//$router->group()

$readJson = static function (): array {
    $body = file_get_contents('php://input');
    if ($body === false) {
        throw new RuntimeException('Impossible de lire la requête.', 500);
    }

    if (trim($body) === '') {
        return [];
    }

    try {
        $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new InvalidArgumentException('Le corps de la requête doit être un JSON valide.', 400, $exception);
    }

    if (!is_array($data)) {
        throw new InvalidArgumentException('Le corps de la requête doit être un objet JSON.', 400);
    }

    return $data;
};

$authorize = static function (array $allowedRoles = [], bool $guestAllowed = false): ?array {
    $user = (new AuthService())->getUtilisateurConnecte();
    if ($user === null) {
        if ($guestAllowed) {
            return null;
        }

        throw new WorkflowException('Vous devez vous connecter.', 401);
    }

    $userId = filter_var($user['id'] ?? null, FILTER_VALIDATE_INT);
    $account = $userId === false ? null : (new UtilisateurModel())->getById($userId);
    $role = $account === null
        ? null
        : (new RoleModel())->getById((int) ($account['role'] ?? 0));
    $roleName = $role['libelle'] ?? null;

    if (!is_string($roleName)) {
        throw new WorkflowException('Votre compte ne dispose pas d’un rôle valide.', 403);
    }

    if (
        $allowedRoles !== []
        && $roleName !== 'Administrateur'
        && !in_array($roleName, $allowedRoles, true)
    ) {
        throw new WorkflowException('Accès interdit.', 403);
    }

    $user['role'] = (int) $account['role'];
    \Flight::app()->set('currentUserRole', $roleName);

    return $user;
};

$validateCsrf = static function (array $data): void {
    CsrfToken::validate($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($data['_csrf'] ?? null));
};

$run = static function (callable $action, int $successStatus = 200, string $message = 'Succès'): void {
    try {
        Reponse::succes($action(), $message, $successStatus);
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        Reponse::erreur('Une erreur interne est survenue.', 500);
    } catch (InvalidArgumentException | RuntimeException $exception) {
        $status = (int) $exception->getCode();
        if ($status < 400 || $status > 499) {
            error_log($exception->getMessage());
            Reponse::erreur('Une erreur interne est survenue.', 500);
            return;
        }

        Reponse::erreur($exception->getMessage(), $status);
    } catch (Throwable $exception) {
        error_log($exception->getMessage());
        Reponse::erreur('Une erreur interne est survenue.', 500);
    }
};

$router->group('/api/v1', function (Router $router) use (
    $authorize,
    $readJson,
    $run,
    $validateCsrf
) {
    $router->get('/csrf', function () use ($run) {
        $run(static function (): array {
            return ['token' => CsrfToken::value()];
        });
    });

    $router->post('/auth/inscription', function () use ($readJson, $run, $validateCsrf) {
        $run(static function () use ($readJson, $validateCsrf): array {
            $data = $readJson();
            $validateCsrf($data);
            (new AuthController())->inscriptionController(
                $data['login'] ?? null,
                $data['password'] ?? null,
                $data['email'] ?? null
            );

            return [];
        }, 201, 'Compte créé.');
    });

    $router->post('/auth/login', function () use ($readJson, $run, $validateCsrf) {
        $run(static function () use ($readJson, $validateCsrf): array {
            $data = $readJson();
            $validateCsrf($data);
            $controller = new AuthController();
            $controller->loginController($data['login'] ?? null, $data['password'] ?? null);
            $user = $controller->utilisateurConnecte();

            return [
                'id' => $user['id'] ?? null,
                'login' => $user['login'] ?? null,
                'email' => $user['email'] ?? null,
                'role' => $user['role'] ?? null,
            ];
        }, 200, 'Connexion réussie.');
    });

    $router->get('/auth/me', function () use ($authorize, $run) {
        $run(static function () use ($authorize): array {
            $user = $authorize();

            return [
                'id' => $user['id'] ?? null,
                'login' => $user['login'] ?? null,
                'email' => $user['email'] ?? null,
                'role' => $user['role'] ?? null,
            ];
        });
    });

    $router->post('/auth/logout', function () use ($authorize, $readJson, $run, $validateCsrf) {
        $run(static function () use ($authorize, $readJson, $validateCsrf): array {
            $authorize();
            $validateCsrf($readJson());
            (new AuthController())->deconnexionController();

            return [];
        }, 200, 'Déconnexion réussie.');
    });

    $router->post('/auth/reinitialiser-mot-de-passe', function () use ($readJson, $run, $validateCsrf) {
        $run(static function () use ($readJson, $validateCsrf): array {
            $data = $readJson();
            $validateCsrf($data);
            (new AuthController())->reinitialisationController(
                $data['login'] ?? null,
                $data['email'] ?? null,
                $data['ancien_mot_de_passe'] ?? null,
                $data['nouveau_mot_de_passe'] ?? null
            );

            return [];
        }, 200, 'Mot de passe modifié.');
    });

    $router->get('/reservations/options', function () use ($authorize, $run) {
        $run(static function () use ($authorize): array {
            $authorize([], true);

            return (new WorkflowController())->optionsReservation();
        });
    });

    $router->get('/reservations', function () use ($authorize, $run) {
        $run(static function () use ($authorize): array {
            $authorize(['Utilisateur', 'Gestionnaire']);

            return (new WorkflowController())->reservations();
        });
    });

    $router->post('/reservations', function () use ($authorize, $readJson, $run, $validateCsrf) {
        $run(static function () use ($authorize, $readJson, $validateCsrf): array {
            $data = $readJson();
            $validateCsrf($data);
            $authorize([], true);
            (new WorkflowController())->ajouterReservation(
                $data['animal_id'] ?? null,
                $data['veterinaire_id'] ?? null,
                $data['date'] ?? null,
                $data['motif'] ?? null,
                $data['proprietaire_nom'] ?? null,
                $data['proprietaire_telephone'] ?? null,
                $data['animal_nom'] ?? null,
                $data['animal_categorie'] ?? null
            );

            return [];
        }, 201, 'Demande de réservation enregistrée.');
    });

    $router->post('/reservations/@id/confirmer', function ($id) use (
        $authorize,
        $readJson,
        $run,
        $validateCsrf
    ) {
        $run(static function () use ($authorize, $id, $readJson, $validateCsrf): array {
            $authorize(['Gestionnaire']);
            $validateCsrf($readJson());
            (new WorkflowController())->confirmerReservation($id, 'confirmee');

            return [];
        }, 200, 'Réservation confirmée.');
    });

    $router->post('/reservations/@id/refuser', function ($id) use (
        $authorize,
        $readJson,
        $run,
        $validateCsrf
    ) {
        $run(static function () use ($authorize, $id, $readJson, $validateCsrf): array {
            $authorize(['Gestionnaire']);
            $validateCsrf($readJson());
            (new WorkflowController())->confirmerReservation($id, 'annulee');

            return [];
        }, 200, 'Réservation refusée.');
    });

    $router->post('/reservations/@id/annuler', function ($id) use (
        $authorize,
        $readJson,
        $run,
        $validateCsrf
    ) {
        $run(static function () use ($authorize, $id, $readJson, $run, $validateCsrf): array {
            $authorize(['Utilisateur', 'Gestionnaire']);
            $validateCsrf($readJson());
            (new WorkflowController())->annulerReservation($id);

            return [];
        }, 200, 'Réservation annulée.');
    });

    $router->get('/animaux', function () use ($authorize, $run) {
        $run(static function () use ($authorize): array {
            $authorize(['Utilisateur']);

            return (new WorkflowController())->mesAnimaux();
        });
    });

    $router->post('/animaux', function () use ($authorize, $readJson, $run, $validateCsrf) {
        $run(static function () use ($authorize, $readJson, $validateCsrf): array {
            $authorize(['Utilisateur']);
            $data = $readJson();
            $validateCsrf($data);
            (new WorkflowController())->ajouterAnimal($data['nom'] ?? null, $data['categorie'] ?? null);

            return [];
        }, 201, 'Animal créé.');
    });

    $router->put('/animaux/@id', function ($id) use ($authorize, $readJson, $run, $validateCsrf) {
        $run(static function () use ($authorize, $id, $readJson, $validateCsrf): array {
            $authorize(['Utilisateur']);
            $data = $readJson();
            $validateCsrf($data);
            (new WorkflowController())->modifierAnimal($id, $data['nom'] ?? null, $data['categorie'] ?? null);

            return [];
        }, 200, 'Animal modifié.');
    });

    $router->delete('/animaux/@id', function ($id) use ($authorize, $readJson, $run, $validateCsrf) {
        $run(static function () use ($authorize, $id, $readJson, $validateCsrf): array {
            $authorize(['Utilisateur']);
            $validateCsrf($readJson());
            (new WorkflowController())->supprimerAnimal($id);

            return [];
        }, 200, 'Animal supprimé.');
    });

    $router->get('/consultations/options', function () use ($authorize, $run) {
        $run(static function () use ($authorize): array {
            $authorize(['Gestionnaire']);

            return (new ConsultationController())->optionsFormulaireController();
        });
    });

    $router->get('/consultations', function () use ($authorize, $run) {
        $run(static function () use ($authorize): array {
            $authorize(['Gestionnaire']);

            return (new ConsultationController())->listeController();
        });
    });

    $router->post('/consultations', function () use ($authorize, $readJson, $run, $validateCsrf) {
        $run(static function () use ($authorize, $readJson, $validateCsrf): array {
            $authorize(['Gestionnaire']);
            $data = $readJson();
            $validateCsrf($data);
            (new ConsultationController())->ajouterController(
                $data['consultation_date'] ?? null,
                $data['veterinaire_id'] ?? null,
                $data['animal_id'] ?? null,
                $data['motif'] ?? null
            );

            return [];
        }, 201, 'Consultation créée.');
    });

    $router->get('/consultations/@id', function ($id) use ($authorize, $run) {
        $run(static function () use ($authorize, $id): array {
            $authorize(['Gestionnaire']);

            return (new ConsultationController())->detailController($id);
        });
    });

    $router->put('/consultations/@id', function ($id) use ($authorize, $readJson, $run, $validateCsrf) {
        $run(static function () use ($authorize, $id, $readJson, $validateCsrf): array {
            $authorize(['Gestionnaire']);
            $data = $readJson();
            $validateCsrf($data);
            (new ConsultationController())->modifierController(
                $id,
                $data['consultation_date'] ?? null,
                $data['veterinaire_id'] ?? null,
                $data['animal_id'] ?? null,
                $data['motif'] ?? null
            );

            return [];
        }, 200, 'Consultation modifiée.');
    });

    $router->delete('/consultations/@id', function ($id) use ($authorize, $readJson, $run, $validateCsrf) {
        $run(static function () use ($authorize, $id, $readJson, $validateCsrf): array {
            $authorize(['Gestionnaire']);
            $validateCsrf($readJson());
            (new ConsultationController())->supprimerController($id);

            return [];
        }, 200, 'Consultation supprimée.');
    });

    $router->get('/dashboard', function () use ($authorize, $run) {
        $run(static function () use ($authorize): array {
            $authorize(['Gestionnaire']);
            $from = $_GET['from'] ?? date('Y-m-01');
            $to = $_GET['to'] ?? date('Y-m-d');

            return (new WorkflowController())->dashboard($from, $to);
        });
    });

    $catalogueControllers = [
        'animaux' => AnimalController::class,
        'proprietaires' => ProprietaireController::class,
        'veterinaires' => VeterinaireController::class,
    ];

    foreach ($catalogueControllers as $resource => $controllerClass) {
        $path = '/catalogue/' . $resource;

        $router->get($path, function () use ($authorize, $controllerClass, $run) {
            $run(static function () use ($authorize, $controllerClass): array {
                $authorize(['Gestionnaire']);

                return (new $controllerClass())->listeController();
            });
        });

        $router->post($path, function () use (
            $authorize,
            $controllerClass,
            $readJson,
            $run,
            $validateCsrf
        ) {
            $run(static function () use ($authorize, $controllerClass, $readJson, $validateCsrf): array {
                $authorize(['Gestionnaire']);
                $data = $readJson();
                $validateCsrf($data);
                (new $controllerClass())->enregistrerController($data);

                return [];
            }, 201, 'Élément créé.');
        });

        $router->put($path . '/@id', function ($id) use (
            $authorize,
            $controllerClass,
            $readJson,
            $run,
            $validateCsrf
        ) {
            $run(static function () use ($authorize, $controllerClass, $id, $readJson, $validateCsrf): array {
                $authorize(['Gestionnaire']);
                $data = $readJson();
                $validateCsrf($data);
                (new $controllerClass())->enregistrerController($data, $id);

                return [];
            }, 200, 'Élément modifié.');
        });

        $router->delete($path . '/@id', function ($id) use (
            $authorize,
            $controllerClass,
            $readJson,
            $run,
            $validateCsrf
        ) {
            $run(static function () use ($authorize, $controllerClass, $id, $readJson, $validateCsrf): array {
                $authorize(['Gestionnaire']);
                $validateCsrf($readJson());
                (new $controllerClass())->supprimerController($id);

                return [];
            }, 200, 'Élément supprimé.');
        });
    }

    $router->get('/utilisateurs', function () use ($authorize, $run) {
        $run(static function () use ($authorize): array {
            $authorize(['Gestionnaire']);

            return (new UtilisateurAdminController())->liste();
        });
    });

    $router->put('/utilisateurs/@id/role', function ($id) use ($authorize, $readJson, $run, $validateCsrf) {
        $run(static function () use ($authorize, $id, $readJson, $validateCsrf): array {
            $user = $authorize(['Gestionnaire']);
            $data = $readJson();
            $validateCsrf($data);
            (new UtilisateurAdminController())->changerRole(
                $id,
                $data['role_id'] ?? null,
                (int) $user['id']
            );

            return [];
        }, 200, 'Rôle modifié.');
    });

    $router->delete('/utilisateurs/@id', function ($id) use ($authorize, $readJson, $run, $validateCsrf) {
        $run(static function () use ($authorize, $id, $readJson, $validateCsrf): array {
            $user = $authorize(['Administrateur']);
            $validateCsrf($readJson());
            (new UtilisateurAdminController())->supprimer(
                $id,
                (int) $user['id'],
                (int) ($user['role'] ?? 0) === 1
            );

            return [];
        }, 200, 'Utilisateur supprimé.');
    });
}, [SecurityHeadersMiddleware::class]);
