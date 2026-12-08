<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs - Administration</title>
    <meta name="description" content="Page listant tous les utilisateurs avec actions de modification et suppression.">
</head>
<body>

    <!-- EN-TÊTE -->
    <header>
        <h1>Administration - Utilisateurs</h1>

        <nav aria-label="Navigation utilisateur">
            <ul>
                <li><a href="#notifications">Notifications <span>(3)</span></a></li>
                <li><a href="#profil">Mon profil</a></li>
                <li><a href="#deconnexion">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <!-- LAYOUT PRINCIPAL -->
    <div>

        <!-- CONTENU PRINCIPAL -->
        <main>


            <!-- TITRE + ACTION PRINCIPALE -->
            <section>
                <h2>Liste des utilisateurs</h2>
                <p>Consultez, modifiez ou supprimez les comptes utilisateurs de la plateforme.</p>
                <p>
                    <a href="#nouvel-utilisateur">+ Ajouter un utilisateur</a>
                </p>
            </section>

            <!-- MESSAGE DE CONFIRMATION (affiché après une action) -->
            <section aria-live="polite">
                <p role="status">Aucune action récente.</p>
            </section>

            <!-- BARRE DE RECHERCHE ET FILTRES -->
            <section>
                <h2>Recherche et filtres</h2>
                <form action="#" method="get">
                    <p>
                        <label for="recherche">Rechercher un utilisateur :</label>
                        <input type="search" id="recherche" name="q" placeholder="Nom ou email...">
                        <button type="submit">Rechercher</button>
                        <a href="#utilisateurs">Réinitialiser</a>
                    </p>
                    <p>
                        <label for="filtre-role">Rôle :</label>
                        <select id="filtre-role" name="role">
                            <option value="">Tous</option>
                            <option value="admin">Administrateur</option>
                            <option value="editeur">Éditeur</option>
                            <option value="client">Client</option>
                        </select>

                        <label for="filtre-statut">Statut :</label>
                        <select id="filtre-statut" name="statut">
                            <option value="">Tous</option>
                            <option value="actif">Actif</option>
                            <option value="inactif">Inactif</option>
                            <option value="suspendu">Suspendu</option>
                        </select>

                        <button type="submit">Filtrer</button>
                    </p>
                </form>
            </section>

            <!-- TABLEAU DES UTILISATEURS -->
            <section>
                <h2>Utilisateurs enregistrés</h2>
                <p>
                    <strong>5</strong> utilisateurs affichés sur <strong>248</strong> au total.
                </p>

                <table>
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
                                <a href="#utilisateur-1">Voir</a>
                                <a href="#utilisateur-1-modifier">Modifier</a>
                                <form action="#" method="post">
                                    <input type="hidden" name="id" value="1">
                                    <input type="hidden" name="action" value="supprimer">
                                    <button type="submit">Supprimer</button>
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
                                <a href="#utilisateur-2">Voir</a>
                                <a href="#utilisateur-2-modifier">Modifier</a>
                                <form action="#" method="post">
                                    <input type="hidden" name="id" value="2">
                                    <input type="hidden" name="action" value="supprimer">
                                    <button type="submit">Supprimer</button>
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
                                <a href="#utilisateur-3">Voir</a>
                                <a href="#utilisateur-3-modifier">Modifier</a>
                                <form action="#" method="post">
                                    <input type="hidden" name="id" value="3">
                                    <input type="hidden" name="action" value="supprimer">
                                    <button type="submit">Supprimer</button>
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
                                <a href="#utilisateur-4">Voir</a>
                                <a href="#utilisateur-4-modifier">Modifier</a>
                                <form action="#" method="post">
                                    <input type="hidden" name="id" value="4">
                                    <input type="hidden" name="action" value="supprimer">
                                    <button type="submit">Supprimer</button>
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
                                <a href="#utilisateur-5">Voir</a>
                                <a href="#utilisateur-5-modifier">Modifier</a>
                                <form action="#" method="post">
                                    <input type="hidden" name="id" value="5">
                                    <input type="hidden" name="action" value="supprimer">
                                    <button type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>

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

            <!-- FORMULAIRE D'ÉDITION (caché par défaut côté logique) -->
            <section id="formulaire-modification">
                <h2>Modifier un utilisateur</h2>
                <form action="#" method="post">
                    <p>
                        <label for="edit-id">ID :</label>
                        <input type="text" id="edit-id" name="id" readonly>
                    </p>
                    <p>
                        <label for="edit-nom">Nom complet :</label>
                        <input type="text" id="edit-nom" name="nom" required>
                    </p>
                    <p>
                        <label for="edit-email">Email :</label>
                        <input type="email" id="edit-email" name="email" required>
                    </p>
                    <p>
                        <label for="edit-role">Rôle :</label>
                        <select id="edit-role" name="role">
                            <option value="admin">Administrateur</option>
                            <option value="editeur">Éditeur</option>
                            <option value="client">Client</option>
                        </select>
                    </p>
                    <p>
                        <label for="edit-statut">Statut :</label>
                        <select id="edit-statut" name="statut">
                            <option value="actif">Actif</option>
                            <option value="inactif">Inactif</option>
                            <option value="suspendu">Suspendu</option>
                        </select>
                    </p>
                    <p>
                        <button type="submit" name="action" value="modifier">Enregistrer les modifications</button>
                        <button type="reset">Annuler</button>
                    </p>
                </form>
            </section>

        </main>
    </div>

</body>
</html>