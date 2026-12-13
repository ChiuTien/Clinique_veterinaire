<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionnaire - Administration</title>
    <meta name="description" content="Page de gestion pour administrer les utilisateurs, produits et commandes.">
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/Bootstrap-icon/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
    <?php include __DIR__ . '/include/sidebar.php'; ?>

    <!-- EN-TÊTE -->
    <header class="page-wrap page-header">
        <h1>Gestionnaire</h1>

       
    </header>

    <!-- LAYOUT PRINCIPAL -->
    <div>

        
        <!-- CONTENU PRINCIPAL -->
        <main class="page-wrap">

            <!-- FIL D'ARIANE -->
            <nav aria-label="Fil d'Ariane" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#accueil">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="#administration">Administration</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Utilisateurs</li>
                </ol>
            </nav>

            <!-- TITRE DE PAGE + ACTION PRINCIPALE -->
            <section class="page-header">
                <h2>Gestion des utilisateurs</h2>
                <p>Gérez les comptes, les rôles et les accès des utilisateurs de la plateforme.</p>
                <p>
                    <a class="btn btn-clinic" href="#nouvel-utilisateur">+ Créer un utilisateur</a>
                    <a class="btn btn-outline-clinic" href="#export">Exporter (CSV)</a>
                    <a class="btn btn-outline-clinic" href="#import">Importer</a>
                </p>
            </section>

            <!-- FILTRES ET RECHERCHE -->
            <section class="clinic-card p-3 mb-4">
                <h2 class="h4">Filtres et recherche</h2>

                <form action="#" method="get">
                    <p class="mb-3">
                        <label class="form-label" for="recherche-utilisateur">Rechercher :</label>
                        <input class="form-control" type="search" id="recherche-utilisateur" name="q" placeholder="Nom, email...">
                    </p>
                    <p class="mb-3">
                        <label class="form-label" for="filtre-role">Rôle :</label>
                        <select class="form-select" id="filtre-role" name="role">
                            <option value="">Tous</option>
                            <option value="admin">Administrateur</option>
                            <option value="editeur">Éditeur</option>
                            <option value="client">Client</option>
                        </select>
                    </p>
                    <p class="mb-3">
                        <label class="form-label" for="filtre-statut">Statut :</label>
                        <select class="form-select" id="filtre-statut" name="statut">
                            <option value="">Tous</option>
                            <option value="actif">Actif</option>
                            <option value="inactif">Inactif</option>
                            <option value="suspendu">Suspendu</option>
                        </select>
                    </p>
                    <p class="mb-3">
                        <label class="form-label" for="filtre-date">Inscription depuis :</label>
                        <input class="form-control" type="date" id="filtre-date" name="date">
                    </p>
                    <p class="mb-0">
                        <button class="btn btn-clinic" type="submit">Appliquer les filtres</button>
                        <a class="btn btn-ghost" href="#reinitialiser">Réinitialiser</a>
                    </p>
                </form>
            </section>

            <!-- ACTIONS GROUPÉES -->
            <section class="clinic-card p-3 mb-4">
                <h2 class="h4">Actions groupées</h2>
                <form action="#" method="post">
                    <p class="mb-0">
                        <label class="form-label" for="action-groupee">Action sur la sélection :</label>
                        <select class="form-select mb-2" id="action-groupee" name="action">
                            <option value="">-- Choisir --</option>
                            <option value="activer">Activer</option>
                            <option value="desactiver">Désactiver</option>
                            <option value="suspendre">Suspendre</option>
                            <option value="supprimer">Supprimer</option>
                        </select>
                        <button class="btn btn-clinic" type="submit">Appliquer</button>
                    </p>
                </form>
            </section>

            <!-- TABLEAU DES UTILISATEURS -->
            <section class="clinic-card p-3 mb-4">
                <h2 class="h4">Liste des utilisateurs</h2>
                <p>Affichage de <strong>1 à 10</strong> sur <strong>248</strong> utilisateurs.</p>

                <form action="#" method="post">
                    <div class="table-responsive">
                    <table class="table table-clinic align-middle">
                        <caption>Utilisateurs de la plateforme</caption>
                        <thead>
                            <tr>
                                <th scope="col">
                                    <input class="form-check-input" type="checkbox" id="select-all" aria-label="Tout sélectionner">
                                </th>
                                <th scope="col">ID</th>
                                <th scope="col">Nom</th>
                                <th scope="col">Email</th>
                                <th scope="col">Rôle</th>
                                <th scope="col">Statut</th>
                                <th scope="col">Inscription</th>
                                <th scope="col">Dernière connexion</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input class="form-check-input" type="checkbox" name="selection[]" value="1" aria-label="Sélectionner Marie Dupont"></td>
                                <td>1</td>
                                <td>Marie Dupont</td>
                                <td><a href="mailto:marie.dupont@example.com">marie.dupont@example.com</a></td>
                                <td>Administrateur</td>
                                <td>Actif</td>
                                <td><time datetime="2025-03-14">14/03/2025</time></td>
                                <td><time datetime="2026-12-08">08/12/2026</time></td>
                                <td>
                                    <a href="#utilisateur-1">Voir</a>
                                    <a href="#utilisateur-1-edit">Modifier</a>
                                    <a href="#utilisateur-1-delete">Supprimer</a>
                                </td>
                            </tr>
                            <tr>
                                <td><input class="form-check-input" type="checkbox" name="selection[]" value="2" aria-label="Sélectionner Jean Martin"></td>
                                <td>2</td>
                                <td>Jean Martin</td>
                                <td><a href="mailto:jean.martin@example.com">jean.martin@example.com</a></td>
                                <td>Éditeur</td>
                                <td>Actif</td>
                                <td><time datetime="2025-06-02">02/06/2025</time></td>
                                <td><time datetime="2026-12-07">07/12/2026</time></td>
                                <td>
                                    <a href="#utilisateur-2">Voir</a>
                                    <a href="#utilisateur-2-edit">Modifier</a>
                                    <a href="#utilisateur-2-delete">Supprimer</a>
                                </td>
                            </tr>
                            <tr>
                                <td><input class="form-check-input" type="checkbox" name="selection[]" value="3" aria-label="Sélectionner Sophie Leroy"></td>
                                <td>3</td>
                                <td>Sophie Leroy</td>
                                <td><a href="mailto:sophie.leroy@example.com">sophie.leroy@example.com</a></td>
                                <td>Client</td>
                                <td>Inactif</td>
                                <td><time datetime="2025-09-18">18/09/2025</time></td>
                                <td><time datetime="2026-11-30">30/11/2026</time></td>
                                <td>
                                    <a href="#utilisateur-3">Voir</a>
                                    <a href="#utilisateur-3-edit">Modifier</a>
                                    <a href="#utilisateur-3-delete">Supprimer</a>
                                </td>
                            </tr>
                            <tr>
                                <td><input class="form-check-input" type="checkbox" name="selection[]" value="4" aria-label="Sélectionner Paul Bernard"></td>
                                <td>4</td>
                                <td>Paul Bernard</td>
                                <td><a href="mailto:paul.bernard@example.com">paul.bernard@example.com</a></td>
                                <td>Client</td>
                                <td>Suspendu</td>
                                <td><time datetime="2026-01-22">22/01/2026</time></td>
                                <td><time datetime="2026-10-15">15/10/2026</time></td>
                                <td>
                                    <a href="#utilisateur-4">Voir</a>
                                    <a href="#utilisateur-4-edit">Modifier</a>
                                    <a href="#utilisateur-4-delete">Supprimer</a>
                                </td>
                            </tr>
                            <tr>
                                <td><input class="form-check-input" type="checkbox" name="selection[]" value="5" aria-label="Sélectionner Julie Petit"></td>
                                <td>5</td>
                                <td>Julie Petit</td>
                                <td><a href="mailto:julie.petit@example.com">julie.petit@example.com</a></td>
                                <td>Éditeur</td>
                                <td>Actif</td>
                                <td><time datetime="2026-04-11">11/04/2026</time></td>
                                <td><time datetime="2026-12-06">06/12/2026</time></td>
                                <td>
                                    <a href="#utilisateur-5">Voir</a>
                                    <a href="#utilisateur-5-edit">Modifier</a>
                                    <a href="#utilisateur-5-delete">Supprimer</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    </div>

                    <p class="mb-0">
                        <button class="btn btn-danger-clinic" type="submit" name="action" value="supprimer-selection">Supprimer la sélection</button>
                        <button class="btn btn-eucalyptus" type="submit" name="action" value="activer-selection">Activer la sélection</button>
                    </p>
                </form>

                <!-- PAGINATION -->
                <nav aria-label="Pagination des utilisateurs" class="mt-3">
                    <ul class="pagination">
                        <li class="page-item"><a class="page-link" href="#page=1" aria-label="Page précédente">« Précédent</a></li>
                        <li class="page-item"><a class="page-link" href="#page=1">1</a></li>
                        <li class="page-item active"><a class="page-link" href="#page=2" aria-current="page">2</a></li>
                        <li class="page-item"><a class="page-link" href="#page=3">3</a></li>
                        <li class="page-item"><a class="page-link" href="#page=4">4</a></li>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                        <li class="page-item"><a class="page-link" href="#page=25">25</a></li>
                        <li class="page-item"><a class="page-link" href="#page=3" aria-label="Page suivante">Suivant »</a></li>
                    </ul>
                </nav>

                <p>
                    <label class="form-label" for="elements-par-page">Éléments par page :</label>
                    <select class="form-select" id="elements-par-page" name="per_page">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </p>
            </section>

            <!-- PANNEAU DÉTAIL / ÉDITION (exemple) -->
            <section class="clinic-card p-3 mb-4">
                <h2 class="h4">Détails de l'utilisateur sélectionné</h2>
                <article>
                    <h3 class="h5">Marie Dupont</h3>
                    <dl>
                        <dt>ID</dt>
                        <dd>1</dd>
                        <dt>Email</dt>
                        <dd><a href="mailto:marie.dupont@example.com">marie.dupont@example.com</a></dd>
                        <dt>Rôle</dt>
                        <dd>Administrateur</dd>
                        <dt>Statut</dt>
                        <dd>Actif</dd>
                        <dt>Téléphone</dt>
                        <dd><a href="tel:+33612345678">06 12 34 56 78</a></dd>
                        <dt>Date d'inscription</dt>
                        <dd><time datetime="2025-03-14">14/03/2025</time></dd>
                        <dt>Dernière connexion</dt>
                        <dd><time datetime="2026-12-08">08/12/2026</time></dd>
                    </dl>

                    <h4>Actions rapides</h4>
                    <ul>
                        <li><a href="#utilisateur-1-edit">Modifier les informations</a></li>
                        <li><a href="#utilisateur-1-password">Réinitialiser le mot de passe</a></li>
                        <li><a href="#utilisateur-1-roles">Gérer les permissions</a></li>
                        <li><a href="#utilisateur-1-history">Voir l'historique</a></li>
                        <li><a href="#utilisateur-1-delete">Supprimer le compte</a></li>
                    </ul>
                </article>
            </section>

            <!-- FORMULAIRE DE CRÉATION / MODIFICATION -->
            <section id="nouvel-utilisateur" class="clinic-card p-3">
                <h2 class="h4">Créer / modifier un utilisateur</h2>
                <form action="#" method="post">
                    <fieldset class="mb-3">
                        <legend>Informations personnelles</legend>
                        <p class="mb-3">
                            <label class="form-label" for="u-nom">Nom complet :</label>
                            <input class="form-control" type="text" id="u-nom" name="nom" required>
                        </p>
                        <p class="mb-3">
                            <label class="form-label" for="u-email">Email :</label>
                            <input class="form-control" type="email" id="u-email" name="email" required>
                        </p>
                        <p class="mb-0">
                            <label class="form-label" for="u-telephone">Téléphone :</label>
                            <input class="form-control" type="tel" id="u-telephone" name="telephone">
                        </p>
                    </fieldset>

                    <fieldset class="mb-3">
                        <legend>Rôle et permissions</legend>
                        <p class="mb-3">
                            <label class="form-label" for="u-role">Rôle :</label>
                            <select class="form-select" id="u-role" name="role" required>
                                <option value="">-- Choisir --</option>
                                <option value="admin">Administrateur</option>
                                <option value="editeur">Éditeur</option>
                                <option value="client">Client</option>
                            </select>
                        </p>
                        <p class="mb-0">
                            <label class="form-label" for="u-statut">Statut :</label>
                            <select class="form-select" id="u-statut" name="statut">
                                <option value="actif">Actif</option>
                                <option value="inactif">Inactif</option>
                                <option value="suspendu">Suspendu</option>
                            </select>
                        </p>
                    </fieldset>

                    <fieldset class="mb-3">
                        <legend>Sécurité</legend>
                        <p class="mb-3">
                            <label class="form-label" for="u-password">Mot de passe :</label>
                            <input class="form-control" type="password" id="u-password" name="password">
                        </p>
                        <p class="mb-3">
                            <label class="form-label" for="u-password-confirm">Confirmer le mot de passe :</label>
                            <input class="form-control" type="password" id="u-password-confirm" name="password_confirm">
                        </p>
                        <p>
                            <input class="form-check-input" type="checkbox" id="u-force-change" name="force_change">
                            <label class="form-check-label" for="u-force-change">Forcer le changement à la première connexion</label>
                        </p>
                    </fieldset>

                    <p class="mb-0">
                        <button class="btn btn-clinic" type="submit">Enregistrer</button>
                        <button class="btn btn-ghost" type="reset">Annuler</button>
                        <a class="btn btn-outline-clinic" href="#utilisateurs">Retour à la liste</a>
                    </p>
                </form>
            </section>

        </main>
    </div>

    
</body>
</html>