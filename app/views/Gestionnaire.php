<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionnaire - Administration</title>
    <meta name="description" content="Page de gestion pour administrer les utilisateurs, produits et commandes.">
</head>
<body>

    <!-- EN-TÊTE -->
    <header>
        <h1>Gestionnaire</h1>

       
    </header>

    <!-- LAYOUT PRINCIPAL -->
    <div>

        
        <!-- CONTENU PRINCIPAL -->
        <main>

            <!-- FIL D'ARIANE -->
            <nav aria-label="Fil d'Ariane">
                <ol>
                    <li><a href="#accueil">Accueil</a></li>
                    <li><a href="#administration">Administration</a></li>
                    <li aria-current="page">Utilisateurs</li>
                </ol>
            </nav>

            <!-- TITRE DE PAGE + ACTION PRINCIPALE -->
            <section>
                <h2>Gestion des utilisateurs</h2>
                <p>Gérez les comptes, les rôles et les accès des utilisateurs de la plateforme.</p>
                <p>
                    <a href="#nouvel-utilisateur">+ Créer un utilisateur</a>
                    <a href="#export">Exporter (CSV)</a>
                    <a href="#import">Importer</a>
                </p>
            </section>

            <!-- FILTRES ET RECHERCHE -->
            <section>
                <h2>Filtres et recherche</h2>

                <form action="#" method="get">
                    <p>
                        <label for="recherche-utilisateur">Rechercher :</label>
                        <input type="search" id="recherche-utilisateur" name="q" placeholder="Nom, email...">
                    </p>
                    <p>
                        <label for="filtre-role">Rôle :</label>
                        <select id="filtre-role" name="role">
                            <option value="">Tous</option>
                            <option value="admin">Administrateur</option>
                            <option value="editeur">Éditeur</option>
                            <option value="client">Client</option>
                        </select>
                    </p>
                    <p>
                        <label for="filtre-statut">Statut :</label>
                        <select id="filtre-statut" name="statut">
                            <option value="">Tous</option>
                            <option value="actif">Actif</option>
                            <option value="inactif">Inactif</option>
                            <option value="suspendu">Suspendu</option>
                        </select>
                    </p>
                    <p>
                        <label for="filtre-date">Inscription depuis :</label>
                        <input type="date" id="filtre-date" name="date">
                    </p>
                    <p>
                        <button type="submit">Appliquer les filtres</button>
                        <a href="#reinitialiser">Réinitialiser</a>
                    </p>
                </form>
            </section>

            <!-- ACTIONS GROUPÉES -->
            <section>
                <h2>Actions groupées</h2>
                <form action="#" method="post">
                    <p>
                        <label for="action-groupee">Action sur la sélection :</label>
                        <select id="action-groupee" name="action">
                            <option value="">-- Choisir --</option>
                            <option value="activer">Activer</option>
                            <option value="desactiver">Désactiver</option>
                            <option value="suspendre">Suspendre</option>
                            <option value="supprimer">Supprimer</option>
                        </select>
                        <button type="submit">Appliquer</button>
                    </p>
                </form>
            </section>

            <!-- TABLEAU DES UTILISATEURS -->
            <section>
                <h2>Liste des utilisateurs</h2>
                <p>Affichage de <strong>1 à 10</strong> sur <strong>248</strong> utilisateurs.</p>

                <form action="#" method="post">
                    <table>
                        <caption>Utilisateurs de la plateforme</caption>
                        <thead>
                            <tr>
                                <th scope="col">
                                    <input type="checkbox" id="select-all" aria-label="Tout sélectionner">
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
                                <td><input type="checkbox" name="selection[]" value="1" aria-label="Sélectionner Marie Dupont"></td>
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
                                <td><input type="checkbox" name="selection[]" value="2" aria-label="Sélectionner Jean Martin"></td>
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
                                <td><input type="checkbox" name="selection[]" value="3" aria-label="Sélectionner Sophie Leroy"></td>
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
                                <td><input type="checkbox" name="selection[]" value="4" aria-label="Sélectionner Paul Bernard"></td>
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
                                <td><input type="checkbox" name="selection[]" value="5" aria-label="Sélectionner Julie Petit"></td>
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

                    <p>
                        <button type="submit" name="action" value="supprimer-selection">Supprimer la sélection</button>
                        <button type="submit" name="action" value="activer-selection">Activer la sélection</button>
                    </p>
                </form>

                <!-- PAGINATION -->
                <nav aria-label="Pagination des utilisateurs">
                    <ul>
                        <li><a href="#page=1" aria-label="Page précédente">« Précédent</a></li>
                        <li><a href="#page=1">1</a></li>
                        <li><a href="#page=2" aria-current="page">2</a></li>
                        <li><a href="#page=3">3</a></li>
                        <li><a href="#page=4">4</a></li>
                        <li>…</li>
                        <li><a href="#page=25">25</a></li>
                        <li><a href="#page=3" aria-label="Page suivante">Suivant »</a></li>
                    </ul>
                </nav>

                <p>
                    <label for="elements-par-page">Éléments par page :</label>
                    <select id="elements-par-page" name="per_page">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </p>
            </section>

            <!-- PANNEAU DÉTAIL / ÉDITION (exemple) -->
            <section>
                <h2>Détails de l'utilisateur sélectionné</h2>
                <article>
                    <h3>Marie Dupont</h3>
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
            <section id="nouvel-utilisateur">
                <h2>Créer / modifier un utilisateur</h2>
                <form action="#" method="post">
                    <fieldset>
                        <legend>Informations personnelles</legend>
                        <p>
                            <label for="u-nom">Nom complet :</label><br>
                            <input type="text" id="u-nom" name="nom" required>
                        </p>
                        <p>
                            <label for="u-email">Email :</label><br>
                            <input type="email" id="u-email" name="email" required>
                        </p>
                        <p>
                            <label for="u-telephone">Téléphone :</label><br>
                            <input type="tel" id="u-telephone" name="telephone">
                        </p>
                    </fieldset>

                    <fieldset>
                        <legend>Rôle et permissions</legend>
                        <p>
                            <label for="u-role">Rôle :</label><br>
                            <select id="u-role" name="role" required>
                                <option value="">-- Choisir --</option>
                                <option value="admin">Administrateur</option>
                                <option value="editeur">Éditeur</option>
                                <option value="client">Client</option>
                            </select>
                        </p>
                        <p>
                            <label for="u-statut">Statut :</label><br>
                            <select id="u-statut" name="statut">
                                <option value="actif">Actif</option>
                                <option value="inactif">Inactif</option>
                                <option value="suspendu">Suspendu</option>
                            </select>
                        </p>
                    </fieldset>

                    <fieldset>
                        <legend>Sécurité</legend>
                        <p>
                            <label for="u-password">Mot de passe :</label><br>
                            <input type="password" id="u-password" name="password">
                        </p>
                        <p>
                            <label for="u-password-confirm">Confirmer le mot de passe :</label><br>
                            <input type="password" id="u-password-confirm" name="password_confirm">
                        </p>
                        <p>
                            <input type="checkbox" id="u-force-change" name="force_change">
                            <label for="u-force-change">Forcer le changement à la première connexion</label>
                        </p>
                    </fieldset>

                    <p>
                        <button type="submit">Enregistrer</button>
                        <button type="reset">Annuler</button>
                        <a href="#utilisateurs">Retour à la liste</a>
                    </p>
                </form>
            </section>

        </main>
    </div>

    
</body>
</html>