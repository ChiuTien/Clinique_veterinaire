<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinique Vétérinaire - Soins pour vos animaux</title>
</head>
<body>
    <?php include __DIR__ . '/../include/header.php' ?>
    <main>

        <!-- Section principale / Hero -->
        <section id="accueil">
            <h1>Bienvenue à la Clinique Vétérinaire des Amis</h1>
            <p>
                Votre partenaire de confiance pour la santé et le bien-être de vos animaux.
                Notre équipe de vétérinaires passionnés est à votre écoute pour des soins
                personnalisés, chaleureux et professionnels.
            </p>
            <button type="button">Prendre rendez-vous</button>
        </section>

        <!-- Services -->
        <section id="services">
            <h2>Nos services</h2>

            <article>
                <h3>Consultations générales</h3>
                <p>Examens de routine, vaccinations et bilans de santé pour chiens, chats et NAC.</p>
            </article>

            <article>
                <h3>Chirurgie</h3>
                <p>Interventions chirurgicales avec un plateau technique moderne et une équipe expérimentée.</p>
            </article>

            <article>
                <h3>Imagerie médicale</h3>
                <p>Radiographie et échographie pour un diagnostic précis et rapide.</p>
            </article>

            <article>
                <h3>Soins dentaires</h3>
                <p>Détartrage, extractions et prévention des maladies bucco-dentaires.</p>
            </article>

            <article>
                <h3>Urgences</h3>
                <p>Prise en charge des urgences vétérinaires pendant les heures d'ouverture.</p>
            </article>

            <article>
                <h3>Toilettage</h3>
                <p>Service de toilettage professionnel pour le confort de votre animal.</p>
            </article>
        </section>

        <!-- Équipe -->
        <section id="equipe">
            <h2>Notre équipe</h2>

            <article>
                <h3>Dr. Sophie Martin</h3>
                <p><strong>Vétérinaire fondatrice</strong></p>
                <p>Spécialiste en médecine interne et chirurgie des animaux de compagnie.</p>
            </article>

            <article>
                <h3>Dr. Thomas Dubois</h3>
                <p><strong>Vétérinaire</strong></p>
                <p>Spécialisé en dermatologie et en soins des NAC (Nouveaux Animaux de Compagnie).</p>
            </article>

            <article>
                <h3>Dr. Julie Lefèvre</h3>
                <p><strong>Vétérinaire</strong></p>
                <p>Passionnée de cardiologie et de médecine préventive.</p>
            </article>

            <article>
                <h3>Marie Petit</h3>
                <p><strong>Assistante vétérinaire</strong></p>
                <p>Accueil, soins et accompagnement des animaux durant leur séjour.</p>
            </article>
        </section>

        <!-- Horaires -->
        <section id="horaires">
            <h2>Horaires d'ouverture</h2>
            <table>
                <thead>
                    <tr>
                        <th>Jour</th>
                        <th>Matin</th>
                        <th>Après-midi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Lundi</td>
                        <td>8h30 - 12h00</td>
                        <td>14h00 - 19h00</td>
                    </tr>
                    <tr>
                        <td>Mardi</td>
                        <td>8h30 - 12h00</td>
                        <td>14h00 - 19h00</td>
                    </tr>
                    <tr>
                        <td>Mercredi</td>
                        <td>8h30 - 12h00</td>
                        <td>14h00 - 19h00</td>
                    </tr>
                    <tr>
                        <td>Jeudi</td>
                        <td>8h30 - 12h00</td>
                        <td>14h00 - 19h00</td>
                    </tr>
                    <tr>
                        <td>Vendredi</td>
                        <td>8h30 - 12h00</td>
                        <td>14h00 - 19h00</td>
                    </tr>
                    <tr>
                        <td>Samedi</td>
                        <td>9h00 - 12h00</td>
                        <td>Fermé</td>
                    </tr>
                    <tr>
                        <td>Dimanche</td>
                        <td colspan="2">Fermé</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- Contact -->
        <section id="contact">
            <h2>Contactez-nous</h2>

            <address>
                <p><strong>Adresse :</strong> 12 rue des Animaux, 75015 Paris</p>
                <p><strong>Téléphone :</strong> <a href="tel:+33123456789">01 23 45 67 89</a></p>
                <p><strong>Email :</strong> <a href="mailto:contact@clinique-amis.fr">contact@clinique-amis.fr</a></p>
            </address>

            <h3>Formulaire de contact</h3>
            <form action="#" method="post">
                <fieldset>
                    <legend>Vos informations</legend>

                    <label for="nom">Nom complet :</label>
                    <input type="text" id="nom" name="nom" required>

                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" required>

                    <label for="telephone">Téléphone :</label>
                    <input type="tel" id="telephone" name="telephone">

                    <label for="animal">Type d'animal :</label>
                    <select id="animal" name="animal">
                        <option value="">-- Choisir --</option>
                        <option value="chien">Chien</option>
                        <option value="chat">Chat</option>
                        <option value="nac">NAC</option>
                        <option value="autre">Autre</option>
                    </select>

                    <label for="message">Message :</label>
                    <textarea id="message" name="message" rows="5" required></textarea>

                    <button type="submit">Envoyer le message</button>
                </fieldset>
            </form>
        </section>

    </main>
    <?php include(__DIR__ . '/../include/footer.php') ?>

</body>
</html>