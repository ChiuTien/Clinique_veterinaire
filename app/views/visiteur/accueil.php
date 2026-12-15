<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinique Vétérinaire - Soins pour vos animaux</title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/Bootstrap-icon/bootstrap-icons.css">
    <style>
        :root {
            --clinic-blue: #2563eb;
            --clinic-blue-dark: #1d4ed8;
            --clinic-ink: #26364a;
            --clinic-muted: #64748b;
            --clinic-background: #f1f5f9;
        }

        body {
            background: var(--clinic-background);
            color: var(--clinic-ink);
            font-family: Arial, sans-serif;
        }

        header,
        footer {
            background: #fff;
        }

        header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem max(1.5rem, calc((100% - 1140px) / 2));
            box-shadow: 0 2px 12px rgba(38, 54, 74, 0.06);
        }

        header > a img {
            width: 52px;
            height: 52px;
            object-fit: contain;
        }

        .navigation ul {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .navigation a {
            display: inline-block;
            padding: 0.55rem 0.8rem;
            border-radius: 0.5rem;
            color: var(--clinic-ink);
            font-weight: 600;
            text-decoration: none;
        }

        .navigation a:hover {
            background: #eff6ff;
            color: var(--clinic-blue);
        }

        .hero {
            overflow: hidden;
            background: linear-gradient(135deg, #fff 0%, #eff6ff 100%);
        }

        .hero-icon {
            display: grid;
            width: 112px;
            height: 112px;
            place-items: center;
            border-radius: 50%;
            background: #dbeafe;
            color: var(--clinic-blue);
            font-size: 3.5rem;
        }

        .eyebrow {
            color: var(--clinic-blue);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .section-heading {
            color: var(--clinic-ink);
            font-weight: 700;
        }

        .clinic-card {
            height: 100%;
            border: 1px solid #e8edf3;
            border-radius: 0.9rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
        }

        .clinic-card-icon {
            display: inline-grid;
            width: 48px;
            height: 48px;
            place-items: center;
            border-radius: 0.75rem;
            background: #eff6ff;
            color: var(--clinic-blue);
            font-size: 1.4rem;
        }

        .text-muted-clinic {
            color: var(--clinic-muted);
        }

        .btn-clinic {
            border-color: var(--clinic-blue);
            background: var(--clinic-blue);
            color: #fff;
        }

        .btn-clinic:hover,
        .btn-clinic:focus {
            border-color: var(--clinic-blue-dark);
            background: var(--clinic-blue-dark);
            color: #fff;
        }

        .table-clinic thead th {
            background: #eff6ff;
            color: var(--clinic-ink);
        }

        footer {
            color: var(--clinic-muted);
        }

        footer h3 {
            color: var(--clinic-ink);
            font-size: 1rem;
            font-weight: 700;
        }

        footer a {
            color: var(--clinic-blue);
        }

        @media (max-width: 576px) {
            header {
                justify-content: center;
                padding: 1rem;
            }

            .navigation ul {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../include/header.php' ?>

    <main>
        <section id="accueil" class="hero py-5">
            <div class="container py-4">
                <div class="row align-items-center g-5">
                    <div class="col-lg-8">
                        <p class="eyebrow mb-3"><i class="bi bi-heart-pulse-fill me-2" aria-hidden="true"></i>La santé de vos compagnons, notre priorité</p>
                        <h1 class="display-5 fw-bold mb-3">Bienvenue à la Clinique Vétérinaire des Amis</h1>
                        <p class="lead text-muted-clinic mb-4">
                            Votre partenaire de confiance pour la santé et le bien-être de vos animaux.
                            Notre équipe de vétérinaires passionnés est à votre écoute pour des soins
                            personnalisés, chaleureux et professionnels.
                        </p>
                        <a class="btn btn-clinic btn-lg" href="/reservations/create">
                            <i class="bi bi-calendar2-heart me-2" aria-hidden="true"></i>Prendre rendez-vous
                        </a>
                    </div>
                    <div class="col-lg-4 d-flex justify-content-center">
                        <div class="hero-icon" aria-hidden="true"><i class="bi bi-hospital"></i></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="py-5">
            <div class="container py-3">
                <div class="text-center mb-4">
                    <p class="eyebrow mb-2">Des soins attentionnés</p>
                    <h2 class="section-heading">Nos services</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <article class="card clinic-card p-3">
                            <div class="card-body">
                                <span class="clinic-card-icon mb-3"><i class="bi bi-clipboard2-pulse" aria-hidden="true"></i></span>
                                <h3 class="h5 fw-bold">Consultations générales</h3>
                                <p class="text-muted-clinic mb-0">Examens de routine, vaccinations et bilans de santé pour chiens, chats et NAC.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <article class="card clinic-card p-3">
                            <div class="card-body">
                                <span class="clinic-card-icon mb-3"><i class="bi bi-bandaid" aria-hidden="true"></i></span>
                                <h3 class="h5 fw-bold">Chirurgie</h3>
                                <p class="text-muted-clinic mb-0">Interventions chirurgicales avec un plateau technique moderne et une équipe expérimentée.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <article class="card clinic-card p-3">
                            <div class="card-body">
                                <span class="clinic-card-icon mb-3"><i class="bi bi-radioactive" aria-hidden="true"></i></span>
                                <h3 class="h5 fw-bold">Imagerie médicale</h3>
                                <p class="text-muted-clinic mb-0">Radiographie et échographie pour un diagnostic précis et rapide.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <article class="card clinic-card p-3">
                            <div class="card-body">
                                <span class="clinic-card-icon mb-3"><i class="bi bi-emoji-smile" aria-hidden="true"></i></span>
                                <h3 class="h5 fw-bold">Soins dentaires</h3>
                                <p class="text-muted-clinic mb-0">Détartrage, extractions et prévention des maladies bucco-dentaires.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <article class="card clinic-card p-3">
                            <div class="card-body">
                                <span class="clinic-card-icon mb-3"><i class="bi bi-telephone-plus" aria-hidden="true"></i></span>
                                <h3 class="h5 fw-bold">Urgences</h3>
                                <p class="text-muted-clinic mb-0">Prise en charge des urgences vétérinaires pendant les heures d'ouverture.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <article class="card clinic-card p-3">
                            <div class="card-body">
                                <span class="clinic-card-icon mb-3"><i class="bi bi-scissors" aria-hidden="true"></i></span>
                                <h3 class="h5 fw-bold">Toilettage</h3>
                                <p class="text-muted-clinic mb-0">Service de toilettage professionnel pour le confort de votre animal.</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section id="equipe" class="py-5 bg-white">
            <div class="container py-3">
                <div class="text-center mb-4">
                    <p class="eyebrow mb-2">À vos côtés</p>
                    <h2 class="section-heading">Notre équipe</h2>
                </div>
                <div class="row g-4">
                    <div class="col-sm-6 col-lg-3">
                        <article class="card clinic-card p-3">
                            <div class="card-body">
                                <span class="clinic-card-icon mb-3"><i class="bi bi-person-heart" aria-hidden="true"></i></span>
                                <h3 class="h5 fw-bold">Dr. Sophie Martin</h3>
                                <p class="fw-semibold mb-2">Vétérinaire fondatrice</p>
                                <p class="text-muted-clinic mb-0">Spécialiste en médecine interne et chirurgie des animaux de compagnie.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <article class="card clinic-card p-3">
                            <div class="card-body">
                                <span class="clinic-card-icon mb-3"><i class="bi bi-person-heart" aria-hidden="true"></i></span>
                                <h3 class="h5 fw-bold">Dr. Thomas Dubois</h3>
                                <p class="fw-semibold mb-2">Vétérinaire</p>
                                <p class="text-muted-clinic mb-0">Spécialisé en dermatologie et en soins des NAC (Nouveaux Animaux de Compagnie).</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <article class="card clinic-card p-3">
                            <div class="card-body">
                                <span class="clinic-card-icon mb-3"><i class="bi bi-person-heart" aria-hidden="true"></i></span>
                                <h3 class="h5 fw-bold">Dr. Julie Lefèvre</h3>
                                <p class="fw-semibold mb-2">Vétérinaire</p>
                                <p class="text-muted-clinic mb-0">Passionnée de cardiologie et de médecine préventive.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <article class="card clinic-card p-3">
                            <div class="card-body">
                                <span class="clinic-card-icon mb-3"><i class="bi bi-person-heart" aria-hidden="true"></i></span>
                                <h3 class="h5 fw-bold">Marie Petit</h3>
                                <p class="fw-semibold mb-2">Assistante vétérinaire</p>
                                <p class="text-muted-clinic mb-0">Accueil, soins et accompagnement des animaux durant leur séjour.</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section id="horaires" class="py-5">
            <div class="container py-3">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-4">
                        <p class="eyebrow mb-2">Nous sommes là pour eux</p>
                        <h2 class="section-heading">Horaires d'ouverture</h2>
                        <p class="text-muted-clinic">Notre équipe vous accueille toute la semaine pour prendre soin de vos animaux.</p>
                    </div>
                    <div class="col-lg-8">
                        <div class="card clinic-card overflow-hidden">
                            <div class="table-responsive">
                                <table class="table table-clinic table-striped align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">Jour</th>
                                            <th scope="col">Matin</th>
                                            <th scope="col">Après-midi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><th scope="row">Lundi</th><td>8h30 - 12h00</td><td>14h00 - 19h00</td></tr>
                                        <tr><th scope="row">Mardi</th><td>8h30 - 12h00</td><td>14h00 - 19h00</td></tr>
                                        <tr><th scope="row">Mercredi</th><td>8h30 - 12h00</td><td>14h00 - 19h00</td></tr>
                                        <tr><th scope="row">Jeudi</th><td>8h30 - 12h00</td><td>14h00 - 19h00</td></tr>
                                        <tr><th scope="row">Vendredi</th><td>8h30 - 12h00</td><td>14h00 - 19h00</td></tr>
                                        <tr><th scope="row">Samedi</th><td>9h00 - 12h00</td><td>Fermé</td></tr>
                                        <tr><th scope="row">Dimanche</th><td colspan="2">Fermé</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="py-5 bg-white">
            <div class="container py-3">
                <div class="text-center mb-4">
                    <p class="eyebrow mb-2">Une question ?</p>
                    <h2 class="section-heading">Contactez-nous</h2>
                </div>
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="card clinic-card p-3">
                            <div class="card-body">
                                <h3 class="h5 fw-bold mb-4">Nos coordonnées</h3>
                                <address class="mb-0">
                                    <p class="d-flex gap-3"><i class="bi bi-geo-alt text-primary" aria-hidden="true"></i><span><strong>Adresse</strong><br>12 rue des Animaux, 75015 Paris</span></p>
                                    <p class="d-flex gap-3"><i class="bi bi-telephone text-primary" aria-hidden="true"></i><span><strong>Téléphone</strong><br><a href="tel:+33123456789">01 23 45 67 89</a></span></p>
                                    <p class="d-flex gap-3 mb-0"><i class="bi bi-envelope text-primary" aria-hidden="true"></i><span><strong>Email</strong><br><a href="mailto:contact@clinique-amis.fr">contact@clinique-amis.fr</a></span></p>
                                </address>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="card clinic-card p-3">
                            <div class="card-body">
                                <h3 class="h5 fw-bold mb-4">Formulaire de contact</h3>
                                <form action="#" method="post">
                                    <fieldset>
                                        <legend class="visually-hidden">Vos informations</legend>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label" for="nom">Nom complet</label>
                                                <input class="form-control" type="text" id="nom" name="nom" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="email">Email</label>
                                                <input class="form-control" type="email" id="email" name="email" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="telephone">Téléphone</label>
                                                <input class="form-control" type="tel" id="telephone" name="telephone">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="animal">Type d'animal</label>
                                                <select class="form-select" id="animal" name="animal">
                                                    <option value="">-- Choisir --</option>
                                                    <option value="chien">Chien</option>
                                                    <option value="chat">Chat</option>
                                                    <option value="nac">NAC</option>
                                                    <option value="autre">Autre</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label" for="message">Message</label>
                                                <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                                            </div>
                                            <div class="col-12">
                                                <button class="btn btn-clinic" type="submit"><i class="bi bi-send me-2" aria-hidden="true"></i>Envoyer le message</button>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="container py-4">
        <?php include(__DIR__ . '/../include/footer.php') ?>
    </div>
</body>
</html>
