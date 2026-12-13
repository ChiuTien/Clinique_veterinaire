<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/Bootstrap-icon/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>

<body>

    <body class="auth-page">
    <div class="auth-card">
        <h1>Créer un compte</h1>
        <p class="subtitle">Remplissez les informations pour vous inscrire.</p>

        <?php if (!empty($erreur)): ?>
        <p class="alert-clinic-error"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="/inscription" method="post">
        <div class="form-group">
            <label class="form-label" for="log">Nom d'utilisateur</label>
            <input class="form-control" type="text" name="log" id="log" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="mdp">Mot de passe</label>
            <input class="form-control" type="password" name="mdp" id="mdp" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="mail">Adresse e-mail</label>
            <input class="form-control" type="email" name="mail" id="mail">
        </div>
        <button class="btn btn-clinic btn-submit" type="submit">S'inscrire</button>
        </form>

        <a href="/" class="auth-footer-link">← Retour à l'accueil</a>
    </div>
\
</body>
</html>