<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Administration</title>
    <meta name="description" content="Tableau de bord d'administration : statistiques, activité récente et gestion.">
</head>
<body>
    <?php 
   // session_start();
    var_dump($_SESSION['auth']);
     ?>
    <!-- EN-TÊTE -->
    <header>
        <h1>Tableau de bord</h1>

        <!-- Barre de recherche globale -->
        <form role="search" action="#" method="get">
            <label for="recherche">Rechercher :</label>
            <input type="search" id="recherche" name="q" placeholder="Rechercher...">
            <button type="submit">Rechercher</button>
        </form>

    </header>

    <!-- LAYOUT PRINCIPAL -->
    <div>

        <!-- CONTENU PRINCIPAL -->
        <main>

            <!-- TITRE DE PAGE -->
            <section id="vue-ensemble">
                <h2>Vue d'ensemble</h2>
                <p>Bienvenue sur votre tableau de bord. Voici un résumé de votre activité.</p>
            </section>

            <!-- CARTES KPI -->
            <section id="statistiques">
                <h2>Indicateurs clés</h2>

                <article>
                    <h3>Chiffre d'affaires</h3>
                    <p><strong>12 450 €</strong></p>
                    <p>+8,2 % vs mois dernier</p>
                </article>

                <article>
                    <h3>Commandes</h3>
                    <p><strong>342</strong></p>
                    <p>+12 vs mois dernier</p>
                </article>

                <article>
                    <h3>Nouveaux clients</h3>
                    <p><strong>87</strong></p>
                    <p>+5,4 % vs mois dernier</p>
                </article>

                <article>
                    <h3>Taux de conversion</h3>
                    <p><strong>3,8 %</strong></p>
                    <p>-0,3 % vs mois dernier</p>
                </article>
            </section>

            <!-- GRAPHIQUES -->
            <section>
                <h2>Graphiques</h2>

                <article>
                    <h3>Évolution du chiffre d'affaires</h3>
                    <figure>
                        <figcaption>Chiffre d'affaires des 12 derniers mois</figcaption>
                        <!-- Emplacement pour un graphique (canvas, svg, bibliothèque JS...) -->
                        <div role="img" aria-label="Graphique en courbe du chiffre d'affaires sur 12 mois">
                            [Emplacement du graphique]
                        </div>
                    </figure>
                </article>

                <article>
                    <h3>Répartition des ventes par catégorie</h3>
                    <figure>
                        <figcaption>Ventes par catégorie de produits</figcaption>
                        <div role="img" aria-label="Graphique en secteurs de la répartition des ventes">
                            [Emplacement du graphique]
                        </div>
                    </figure>
                </article>
            </section>

            <!-- TABLEAU COMMANDES RÉCENTES -->
            <section id="commandes">
                <h2>Commandes récentes</h2>

                <table>
                    <caption>Les 10 dernières commandes</caption>
                    <thead>
                        <tr>
                            <th scope="col">N° commande</th>
                            <th scope="col">Client</th>
                            <th scope="col">Date</th>
                            <th scope="col">Montant</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">#CMD-1042</th>
                            <td>Marie Dupont</td>
                            <td><time datetime="2026-12-08">08/12/2026</time></td>
                            <td>129,90 €</td>
                            <td>Expédiée</td>
                            <td>
                                <a href="#cmd-1042">Voir</a>
                                <a href="#cmd-1042-edit">Modifier</a>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">#CMD-1041</th>
                            <td>Jean Martin</td>
                            <td><time datetime="2026-12-08">08/12/2026</time></td>
                            <td>59,00 €</td>
                            <td>En attente</td>
                            <td>
                                <a href="#cmd-1041">Voir</a>
                                <a href="#cmd-1041-edit">Modifier</a>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">#CMD-1040</th>
                            <td>Sophie Leroy</td>
                            <td><time datetime="2026-12-07">07/12/2026</time></td>
                            <td>249,50 €</td>
                            <td>Livrée</td>
                            <td>
                                <a href="#cmd-1040">Voir</a>
                                <a href="#cmd-1040-edit">Modifier</a>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">#CMD-1039</th>
                            <td>Paul Bernard</td>
                            <td><time datetime="2026-12-07">07/12/2026</time></td>
                            <td>89,00 €</td>
                            <td>Annulée</td>
                            <td>
                                <a href="#cmd-1039">Voir</a>
                                <a href="#cmd-1039-edit">Modifier</a>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6">
                                <a href="#commandes">Voir toutes les commandes</a>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </section>

            <!-- ACTIVITÉ RÉCENTE -->
            <section>
                <h2>Activité récente</h2>
                <ul>
                    <li>
                        <time datetime="2026-12-08T10:42">08/12/2026 à 10h42</time> —
                        Nouvelle commande <a href="#cmd-1042">#CMD-1042</a> par <strong>Marie Dupont</strong>
                    </li>
                    <li>
                        <time datetime="2026-12-08T09:15">08/12/2026 à 09h15</time> —
                        Nouveau client inscrit : <strong>Jean Martin</strong>
                    </li>
                    <li>
                        <time datetime="2026-12-07T18:30">07/12/2026 à 18h30</time> —
                        Commande <a href="#cmd-1040">#CMD-1040</a> livrée
                    </li>
                    <li>
                        <time datetime="2026-12-07T14:05">07/12/2026 à 14h05</time> —
                        Stock faible : <strong>Produit X</strong> (5 unités restantes)
                    </li>
                </ul>
            </section>

            <!-- TÂCHES / TODO -->
            <section>
                <h2>Tâches à faire</h2>
                <ul>
                    <li><input type="checkbox" id="tache1" checked disabled> <label for="tache1">Valider les commandes en attente</label></li>
                    <li><input type="checkbox" id="tache2"> <label for="tache2">Réapprovisionner le produit X</label></li>
                    <li><input type="checkbox" id="tache3"> <label for="tache3">Répondre aux messages clients</label></li>
                    <li><input type="checkbox" id="tache4"> <label for="tache4">Préparer le rapport mensuel</label></li>
                </ul>
            </section>

        </main>
    </div>


</body>
</html>