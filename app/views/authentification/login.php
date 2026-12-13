<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>

    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/Bootstrap-icon/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>

<body class="auth-page">
    <div class="auth-card">
        <h1>Bienvenue !</h1>
        <p class="subtitle">Connectez-vous à votre compte.</p>

        <?php if (!empty($erreur)): ?>
            <p class="alert-clinic-error"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post" action="/login">
            <div class="form-group">
                <label class="form-label" for="username">Nom d'utilisateur</label>
                <input
                    class="form-control"
                    type="text"
                    name="username"
                    id="username"
                    value="<?= htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Votre nom d'utilisateur"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Mot de passe</label>
                <input
                    class="form-control"
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Votre mot de passe"
                    required
                >
            </div>

            <button class="btn btn-clinic btn-submit" type="submit">Se connecter</button>
        </form>

        <div class="auth-links">
            <a href="/reinitialisationMdp">Mot de passe oublié ?</a>
            <a href="/inscription">Créer un compte</a>
        </div>

    </div>

</body>
</html>
