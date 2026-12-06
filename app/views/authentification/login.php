<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
    <style>
        /* ----- Reset léger & base ----- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Roboto, system-ui, -apple-system, BlinkMacSystemFont, 'Helvetica Neue', sans-serif;
            background: linear-gradient(145deg, #fbe9f0 0%, #ede0f5 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            line-height: 1.5;
            color: #3a2c3f;
        }

        /* ----- Conteneur principal (fieldset) ----- */
        fieldset {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid #e7c6e0;
            border-radius: 2rem;
            box-shadow: 0 20px 40px -12px rgba(158, 92, 173, 0.25),
                        0 8px 20px -8px rgba(214, 142, 188, 0.2);
            padding: 2rem 2.25rem 2.25rem;
            width: 100%;
            max-width: 400px;
            transition: box-shadow 0.2s ease;
        }

        fieldset:hover {
            box-shadow: 0 24px 48px -12px rgba(158, 92, 173, 0.35),
                        0 10px 24px -8px rgba(214, 142, 188, 0.25);
        }

        /* ----- Légende (titre) ----- */
        legend {
            font-size: 1.6rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #7b3f8f;
            padding: 0 0.75rem;
            background: linear-gradient(135deg, #b86b9e, #9b5e9e);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            /* astuce pour que le dégradé reste lisible sur fond clair */
            background-color: #fbe9f0;
            border-radius: 40px;
            display: inline-block;
        }

        /* ----- Paragraphe d'intro / messages ----- */
        fieldset > p:first-of-type {
            font-size: 0.95rem;
            color: #6b4e6e;
            margin-top: 0.25rem;
            margin-bottom: 1.5rem;
            padding-left: 0.25rem;
        }

        /* ----- Message d'erreur (hors fieldset) ----- */
        body > p {
            max-width: 400px;
            width: 100%;
            background: #ffe4ea;
            border-left: 5px solid #d45d7a;
            color: #a12b4a;
            padding: 0.9rem 1.25rem;
            border-radius: 1rem;
            font-size: 0.95rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
            box-shadow: 0 6px 16px -8px rgba(200, 80, 120, 0.3);
            border: 1px solid #fbc2cf;
            border-left-width: 5px;
        }

        /* ----- Formulaire ----- */
        form {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        /* Chaque paragraphe contenant label + input */
        form > p {
            margin-bottom: 1.2rem;
        }

        form > p:last-of-type {
            margin-bottom: 0.5rem;
            margin-top: 0.25rem;
        }

        /* ----- Labels ----- */
        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: #6f4d74;
            margin-bottom: 0.4rem;
            letter-spacing: 0.01em;
        }

        /* ----- Champs de saisie ----- */
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 0.85rem 1.1rem;
            font-size: 1rem;
            background: #fefaff;
            border: 1.5px solid #e2c6e8;
            border-radius: 1.25rem;
            color: #332233;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
            font-family: inherit;
            box-shadow: inset 0 2px 4px rgba(190, 150, 200, 0.08);
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #b77bc9;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(200, 140, 210, 0.25),
                        inset 0 1px 3px rgba(160, 100, 170, 0.1);
        }

        input[type="text"]::placeholder,
        input[type="password"]::placeholder {
            color: #b39eb8;
            font-style: italic;
            font-size: 0.9rem;
        }

        /* ----- Bouton de connexion ----- */
        button[type="submit"] {
            width: 100%;
            padding: 0.9rem 1.5rem;
            background: linear-gradient(135deg, #c97bb8, #a668b0);
            border: none;
            border-radius: 2rem;
            color: white;
            font-size: 1.05rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 12px 24px -12px #b369a4,
                        0 4px 10px -4px #d9a0cc;
            margin-top: 0.5rem;
            font-family: inherit;
            border: 1px solid #dba9d1;
        }

        button[type="submit"]:hover {
            background: linear-gradient(135deg, #b96aa9, #97559f);
            box-shadow: 0 16px 28px -12px #a55396,
                        0 6px 14px -6px #c986bb;
            transform: translateY(-1px);
        }

        button[type="submit"]:active {
            transform: translateY(1px);
            box-shadow: 0 8px 16px -8px #a55396,
                        0 2px 6px -2px #c986bb;
        }

        /* ----- Lien d'inscription (en bas) ----- */
        body > a {
            margin-top: 1.75rem;
            display: inline-block;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            padding: 0.7rem 2rem;
            border-radius: 3rem;
            color: #895c8f;
            font-weight: 500;
            text-decoration: none;
            font-size: 0.95rem;
            border: 1px solid #e3c5e6;
            box-shadow: 0 6px 16px -10px #b691b5;
            transition: background 0.2s, color 0.2s, border-color 0.2s, box-shadow 0.2s;
            letter-spacing: 0.01em;
        }

        body > a:hover {
            background: #f8ecf5;
            color: #6f3b7a;
            border-color: #c99bca;
            box-shadow: 0 8px 20px -8px #b87cae;
        }

        /* ----- Petits ajustements pour très petits écrans ----- */
        @media (max-width: 420px) {
            fieldset {
                padding: 1.5rem 1.5rem 1.8rem;
                border-radius: 1.75rem;
            }

            legend {
                font-size: 1.4rem;
                padding: 0 0.5rem;
            }

            input[type="text"],
            input[type="password"] {
                padding: 0.75rem 1rem;
                font-size: 0.95rem;
            }

            button[type="submit"] {
                padding: 0.8rem 1.2rem;
                font-size: 1rem;
            }

            body > a {
                padding: 0.6rem 1.8rem;
                font-size: 0.9rem;
            }
        }

        /* Accessibilité : focus visible sur le lien */
        body > a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid #c97bb8;
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <?php if(!empty($erreur)): ?>
        <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <fieldset>
        <legend>Connexion</legend>
        <p>Veuillez entrer vos informations de connexion :</p>
        <form method="post" action="/login">
            <p>
                <label for="username">Nom d'utilisateur :</label><br>
                <input type="text" name="username" id="username"
                value="<?=htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </p>
            <p>
                <label for="password">Mot de passe :</label><br>
                <input type="password" name="password" id="password" required>
            </p>
            <p>
                <button type="submit">Se connecter</button>
            </p>
        </form>
    </fieldset>
    <a href="/inscription">S'inscrire</a>
</body>
</html>