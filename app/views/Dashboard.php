<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Administration</title>
    <meta name="description" content="Tableau de bord d'administration : statistiques, activité récente et gestion.">
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/Bootstrap-icon/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
    <?php include __DIR__ . '/include/sidebar.php'; ?>

    <!-- EN-TÊTE -->
    <header class="page-wrap d-flex flex-wrap justify-content-between align-items-center gap-3">
        <h1 class="mb-0">Tableau de bord</h1>

        <!-- Barre de recherche globale -->
        <form class="d-flex flex-wrap align-items-end gap-2" role="search" action="#" method="get">
            <label class="form-label mb-0" for="recherche">Rechercher :</label>
            <input class="form-control" type="search" id="recherche" name="q" placeholder="Rechercher...">
            <button class="btn btn-clinic" type="submit">Rechercher</button>
        </form>

    </header>

    <main class="page-wrap">

            <!-- TITRE DE PAGE -->
            <section id="vue-ensemble" class="mb-4">
                <h2 class="mb-2">Vue d'ensemble</h2>
                <p>Bienvenue sur votre tableau de bord. Voici un résumé de votre activité.</p>
            </section>

            <!-- CARTES KPI -->
            <section id="statistiques" class="mb-4">
                <h2 class="mb-3">Indicateurs clés</h2>
                <div class="row g-3">

                <article class="col-12 col-sm-6 col-xl-3">
                    <div class="clinic-card h-100 p-3">
                        <h3 class="h6">Chiffre d'affaires</h3>
                        <p class="fs-3 fw-bold mb-1">12 450 €</p>
                        <p class="text-muted-clinic small mb-0">+8,2 % vs mois dernier</p>
                    </div>
                </article>

                <article class="col-12 col-sm-6 col-xl-3">
                    <div class="clinic-card h-100 p-3">
                        <h3 class="h6">Commandes</h3>
                        <p class="fs-3 fw-bold mb-1">342</p>
                        <p class="text-muted-clinic small mb-0">+12 vs mois dernier</p>
                    </div>
                </article>

                <article class="col-12 col-sm-6 col-xl-3">
                    <div class="clinic-card h-100 p-3">
                        <h3 class="h6">Nouveaux clients</h3>
                        <p class="fs-3 fw-bold mb-1">87</p>
                        <p class="text-muted-clinic small mb-0">+5,4 % vs mois dernier</p>
                    </div>
                </article>

                <article class="col-12 col-sm-6 col-xl-3">
                    <div class="clinic-card h-100 p-3">
                        <h3 class="h6">Taux de conversion</h3>
                        <p class="fs-3 fw-bold mb-1">3,8 %</p>
                        <p class="text-muted-clinic small mb-0">-0,3 % vs mois dernier</p>
                    </div>
                </article>
                </div>
            </section>

            <!-- GRAPHIQUES -->
            <section class="mb-4">
                <h2 class="mb-3">Graphiques</h2>
                <div class="row g-3">

                <article class="col-12 col-lg-6">
                    <div class="clinic-card h-100 p-3">
                    <h3 class="h5">Évolution du chiffre d'affaires</h3>
                    <figure>
                        <figcaption>Chiffre d'affaires des 12 derniers mois</figcaption>
                        <!-- Emplacement pour un graphique (canvas, svg, bibliothèque JS...) -->
                        <div class="bg-clinique rounded p-4 text-center" role="img" aria-label="Graphique en courbe du chiffre d'affaires sur 12 mois">
                            [Emplacement du graphique]
                        </div>
                    </figure>
                    </div>
                </article>

                <article class="col-12 col-lg-6">
                    <div class="clinic-card h-100 p-3">
                    <h3 class="h5">Répartition des ventes par catégorie</h3>
                    <figure>
                        <figcaption>Ventes par catégorie de produits</figcaption>
                        <div class="bg-clinique rounded p-4 text-center" role="img" aria-label="Graphique en secteurs de la répartition des ventes">
                            [Emplacement du graphique]
                        </div>
                    </figure>
                    </div>
                </article>
                </div>
            </section>

            <!-- TABLEAU COMMANDES RÉCENTES -->
            <section id="commandes" class="mb-4">
                <h2 class="mb-3">Commandes récentes</h2>

                <div class="clinic-card p-3">
                    <div class="table-responsive">
                <table class="table table-clinic align-middle mb-0">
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
                                <a class="btn btn-outline-clinic" href="#commandes">Voir toutes les commandes</a>
                            </td>
                        </tr>
                    </tfoot>
                </table>
                    </div>
                </div>
            </section>

            <!-- ACTIVITÉ RÉCENTE -->
            <section class="clinic-card p-3 mb-4">
                <h2 class="h4">Activité récente</h2>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0">
                        <time datetime="2026-12-08T10:42">08/12/2026 à 10h42</time> —
                        Nouvelle commande <a href="#cmd-1042">#CMD-1042</a> par <strong>Marie Dupont</strong>
                    </li>
                    <li class="list-group-item px-0">
                        <time datetime="2026-12-08T09:15">08/12/2026 à 09h15</time> —
                        Nouveau client inscrit : <strong>Jean Martin</strong>
                    </li>
                    <li class="list-group-item px-0">
                        <time datetime="2026-12-07T18:30">07/12/2026 à 18h30</time> —
                        Commande <a href="#cmd-1040">#CMD-1040</a> livrée
                    </li>
                    <li class="list-group-item px-0">
                        <time datetime="2026-12-07T14:05">07/12/2026 à 14h05</time> —
                        Stock faible : <strong>Produit X</strong> (5 unités restantes)
                    </li>
                </ul>
            </section>

            <!-- TÂCHES / TODO -->
            <section class="clinic-card p-3">
                <h2 class="h4">Tâches à faire</h2>
                <ul class="list-unstyled mb-0">
                    <li class="form-check mb-2"><input class="form-check-input" type="checkbox" id="tache1" checked disabled> <label class="form-check-label" for="tache1">Valider les commandes en attente</label></li>
                    <li class="form-check mb-2"><input class="form-check-input" type="checkbox" id="tache2"> <label class="form-check-label" for="tache2">Réapprovisionner le produit X</label></li>
                    <li class="form-check mb-2"><input class="form-check-input" type="checkbox" id="tache3"> <label class="form-check-label" for="tache3">Répondre aux messages clients</label></li>
                    <li class="form-check mb-2"><input class="form-check-input" type="checkbox" id="tache4"> <label class="form-check-label" for="tache4">Préparer le rapport mensuel</label></li>
                </ul>
            </section>

    </main>


</body>
</html>