<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        }

        h1 {
            text-align: center;
            color: #26364a;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #888;
            font-size: 14px;
            margin-bottom: 30px;
        }

        fieldset {
            border: none;
        }

        legend {
            display: none;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 5px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #2563eb;
            text-decoration: none;
            font-size: 14px;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Créer un compte</h1>
        <p class="subtitle">Remplissez les informations pour vous inscrire.</p>

        <?php if (!empty($erreur)): ?>
            <p class="error">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form action="/inscription" method="post">
            <fieldset>
                <legend>Inscription</legend>

                <div class="form-group">
                    <label for="log">Nom d'utilisateur</label>
                    <input
                        type="text"
                        name="log"
                        id="log"
                        value="<?= htmlspecialchars($log ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Votre nom d'utilisateur"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="mdp">Mot de passe</label>
                    <input
                        type="password"
                        name="mdp"
                        id="mdp"
                        placeholder="Votre mot de passe"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="mail">Adresse e-mail</label>
                    <input
                        type="email"
                        name="mail"
                        id="mail"
                        value="<?= htmlspecialchars($mail ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="exemple@email.com"
                    >
                </div>

                <button type="submit">S'inscrire</button>

            </fieldset>
        </form>

        <a href="/" class="back">← Retour à l'accueil</a>

    </div>

</body>
</html>