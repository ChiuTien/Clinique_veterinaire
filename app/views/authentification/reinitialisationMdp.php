```php
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation du mot de passe</title>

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
            max-width: 450px;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        }

        h1 {
            text-align: center;
            color: #26364a;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #888;
            font-size: 14px;
            line-height: 1.5;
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
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 5px;
        }

        button:hover {
            background: #1d4ed8;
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

        @media (max-width: 480px) {
            .container {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Réinitialisation</h1>

        <p class="subtitle">
            Remplissez les informations ci-dessous pour modifier votre mot de passe.
        </p>

        <form method="post" action="/reinitialisationMdp">
            <fieldset>
                <legend>Réinitialisation du mot de passe</legend>

                <div class="form-group">
                    <label for="login">Nom d'utilisateur</label>
                    <input
                        type="text"
                        name="login"
                        id="login"
                        placeholder="Entrez votre nom d'utilisateur"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="mail">Adresse e-mail</label>
                    <input
                        type="email"
                        name="mail"
                        id="mail"
                        placeholder="Entrez votre adresse e-mail"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="ancienMdp">Ancien mot de passe</label>
                    <input
                        type="password"
                        name="ancienMdp"
                        id="ancienMdp"
                        placeholder="Entrez votre ancien mot de passe"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="mdp">Nouveau mot de passe</label>
                    <input
                        type="password"
                        name="mdp"
                        id="mdp"
                        placeholder="Entrez votre nouveau mot de passe"
                        required
                    >
                </div>

                <button type="submit">
                    Réinitialiser le mot de passe
                </button>

            </fieldset>
        </form>

        <a href="/" class="back">← Retour à la connexion</a>

    </div>

</body>
</html>
```