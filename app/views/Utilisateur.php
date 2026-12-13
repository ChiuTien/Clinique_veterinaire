<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs - Administration</title>
    <meta name="description" content="Page listant tous les utilisateurs avec actions de modification et suppression.">
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/Bootstrap-icon/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
    <?php include __DIR__ . '/include/sidebar.php'; ?>

    <!-- EN-TÊTE -->
    <header class="page-wrap d-flex flex-wrap justify-content-between align-items-center gap-3">
        <h1>Administration - Utilisateurs</h1>

        <nav aria-label="Navigation utilisateur">
            <ul class="nav nav-pills">
                <li class="nav-item"><a class="nav-link" href="#notifications">Notifications <span>(3)</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#profil">Mon profil</a></li>
                <li class="nav-item"><a class="nav-link" href="#deconnexion">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <main class="page-wrap">


            <!-- TITRE + ACTION PRINCIPALE -->
            <section class="page-header">
                <h2>Liste des utilisateurs</h2>
                <p>Consultez, modifiez ou supprimez les comptes utilisateurs de la plateforme.</p>
                <p>
                    <a class="btn btn-clinic" href="#nouvel-utilisateur">+ Ajouter un utilisateur</a>
                </p>
            </section>

            <!-- MESSAGE DE CONFIRMATION (affiché après une action) -->
            <section class="mb-4" aria-live="polite">
                <p class="alert-clinic-info" role="status">Aucune action récente.</p>
            </section>

            <!-- BARRE DE RECHERCHE ET FILTRES -->
            <section class="clinic-card p-3 mb-4">
                <h2 class="h4">Recherche et filtres</h2>
                <form class="row g-3" action="#" method="get">
                    <p class="col-12 col-md-6 mb-0">
                        <label class="form-label" for="recherche">Rechercher un utilisateur :</label>
                        <input class="form-control" type="search" id="recherche" name="q" placeholder="Nom ou email...">
                    </p>
                    <p class="col-12 col-md-3 mb-0">
                        <label class="form-label" for="filtre-role">Rôle :</label>
                        <select class="form-select" id="filtre-role" name="role">
                            <option value="">Tous</option>
                            <option value="admin">Administrateur</option>
                            <option value="editeur">Éditeur</option>
                            <option value="client">Client</option>
                        </select>

                        <label class="form-label" for="filtre-statut">Statut :</label>
                        <select class="form-select" id="filtre-statut" name="statut">
                            <option value="">Tous</option>
                            <option value="actif">Actif</option>
                            <option value="inactif">Inactif</option>
                            <option value="suspendu">Suspendu</option>
                        </select>

                        <button class="btn btn-clinic" type="submit">Filtrer</button>
                    </p>
                </form>
            </section>

            <!-- TABLEAU DES UTILISATEURS -->
            <section class="clinic-card p-3 mb-4">
                <h2 class="h4">Utilisateurs enregistrés</h2>
                <p>
                    <strong>5</strong> utilisateurs affichés sur <strong>248</strong> au total.
                </p>

                <div class="table-responsive">
                <table class="table table-clinic align-middle">
                    <caption>Liste des utilisateurs de la plateforme</caption>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nom</th>
                            <th scope="col">Email</th>
                            <th scope="col">Rôle</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Inscription</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Marie Dupont</td>
                            <td><a href="mailto:marie.dupont@example.com">marie.dupont@example.com</a></td>
                            <td>Administrateur</td>
                            <td>Actif</td>
                            <td><time datetime="2025-03-14">14/03/2025</time></td>
                            <td>
                                <a class="btn btn-sm btn-outline-clinic" href="#utilisateur-1">Voir</a>
                                <a class="btn btn-sm btn-outline-clinic" href="#utilisateur-1-modifier">Modifier</a>
                                <form class="d-inline" action="#" method="post">
                                    <input type="hidden" name="id" value="1">
                                    <input type="hidden" name="action" value="supprimer">
                                    <button class="btn btn-sm btn-danger-clinic" type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Jean Martin</td>
                            <td><a href="mailto:jean.martin@example.com">jean.martin@example.com</a></td>
                            <td>Éditeur</td>
                            <td>Actif</td>
                            <td><time datetime="2025-06-02">02/06/2025</time></td>
                            <td>
                                <a class="btn btn-sm btn-outline-clinic" href="#utilisateur-2">Voir</a>
                                <a class="btn btn-sm btn-outline-clinic" href="#utilisateur-2-modifier">Modifier</a>
                                <form class="d-inline" action="#" method="post">
                                    <input type="hidden" name="id" value="2">
                                    <input type="hidden" name="action" value="supprimer">
                                    <button class="btn btn-sm btn-danger-clinic" type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Sophie Leroy</td>
                            <td><a href="mailto:sophie.leroy@example.com">sophie.leroy@example.com</a></td>
                            <td>Client</td>
                            <td>Inactif</td>
                            <td><time datetime="2025-09-18">18/09/2025</time></td>
                            <td>
                                <a class="btn btn-sm btn-outline-clinic" href="#utilisateur-3">Voir</a>
                                <a class="btn btn-sm btn-outline-clinic" href="#utilisateur-3-modifier">Modifier</a>
                                <form class="d-inline" action="#" method="post">
                                    <input type="hidden" name="id" value="3">
                                    <input type="hidden" name="action" value="supprimer">
                                    <button class="btn btn-sm btn-danger-clinic" type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Paul Bernard</td>
                            <td><a href="mailto:paul.bernard@example.com">paul.bernard@example.com</a></td>
                            <td>Client</td>
                            <td>Suspendu</td>
                            <td><time datetime="2026-01-22">22/01/2026</time></td>
                            <td>
                                <a class="btn btn-sm btn-outline-clinic" href="#utilisateur-4">Voir</a>
                                <a class="btn btn-sm btn-outline-clinic" href="#utilisateur-4-modifier">Modifier</a>
                                <form class="d-inline" action="#" method="post">
                                    <input type="hidden" name="id" value="4">
                                    <input type="hidden" name="action" value="supprimer">
                                    <button class="btn btn-sm btn-danger-clinic" type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>Julie Petit</td>
                            <td><a href="mailto:julie.petit@example.com">julie.petit@example.com</a></td>
                            <td>Éditeur</td>
                            <td>Actif</td>
                            <td><time datetime="2026-04-11">11/04/2026</time></td>
                            <td>
                                <a class="btn btn-sm btn-outline-clinic" href="#utilisateur-5">Voir</a>
                                <a class="btn btn-sm btn-outline-clinic" href="#utilisateur-5-modifier">Modifier</a>
                                <form class="d-inline" action="#" method="post">
                                    <input type="hidden" name="id" value="5">
                                    <input type="hidden" name="action" value="supprimer">
                                    <button class="btn btn-sm btn-danger-clinic" type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </section>

            <!-- PAGINATION -->
            <nav aria-label="Pagination des utilisateurs" class="mb-4">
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

            <!-- FORMULAIRE D'ÉDITION (caché par défaut côté logique) -->
            <section id="formulaire-modification" class="clinic-card p-3">
                <h2 class="h4">Modifier un utilisateur</h2>
                <form action="#" method="post">
                    <p class="mb-3">
                        <label class="form-label" for="edit-id">ID :</label>
                        <input class="form-control" type="text" id="edit-id" name="id" readonly>
                    </p>
                    <p class="mb-3">
                        <label class="form-label" for="edit-nom">Nom complet :</label>
                        <input class="form-control" type="text" id="edit-nom" name="nom" required>
                    </p>
                    <p class="mb-3">
                        <label class="form-label" for="edit-email">Email :</label>
                        <input class="form-control" type="email" id="edit-email" name="email" required>
                    </p>
                    <p class="mb-3">
                        <label class="form-label" for="edit-role">Rôle :</label>
                        <select class="form-select" id="edit-role" name="role">
                            <option value="admin">Administrateur</option>
                            <option value="editeur">Éditeur</option>
                            <option value="client">Client</option>
                        </select>
                    </p>
                    <p class="mb-3">
                        <label class="form-label" for="edit-statut">Statut :</label>
                        <select class="form-select" id="edit-statut" name="statut">
                            <option value="actif">Actif</option>
                            <option value="inactif">Inactif</option>
                            <option value="suspendu">Suspendu</option>
                        </select>
                    </p>
                    <p class="mb-0">
                        <button class="btn btn-clinic" type="submit" name="action" value="modifier">Enregistrer les modifications</button>
                        <button class="btn btn-ghost" type="reset">Annuler</button>
                    </p>
                </form>
            </section>

        </main>

</body>
</html>