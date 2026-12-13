```php
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation du mot de passe</title>

    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/Bootstrap-icon/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>

<body class="auth-page">
  <div class="auth-card">
    <h1>Réinitialisation</h1>

    <p class="subtitle">
        Remplissez les informations ci-dessous pour modifier votre mot de passe.
    </p>

    <?php if (!empty($erreur)): ?>
        <p class="alert-clinic-error"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="/reinitialisationMdp">
        <div class="form-group">
            <label class="form-label" for="login">Nom d'utilisateur</label>
            <input
                class="form-control"
                type="text"
                name="login"
                id="login"
                value="<?= htmlspecialchars($login ?? '', ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Entrez votre nom d'utilisateur"
                required
            >
        </div>

        <div class="form-group">
            <label class="form-label" for="mail">Adresse e-mail</label>
            <input
                class="form-control"
                type="email"
                name="mail"
                id="mail"
                value="<?= htmlspecialchars($mail ?? '', ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Entrez votre adresse e-mail"
                required
            >
        </div>

        <div class="form-group">
            <label class="form-label" for="ancienMdp">Ancien mot de passe</label>
            <input
                class="form-control"
                type="password"
                name="ancienMdp"
                id="ancienMdp"
                placeholder="Entrez votre ancien mot de passe"
                required
            >
        </div>

        <div class="form-group">
            <label class="form-label" for="mdp">Nouveau mot de passe</label>
            <input
                class="form-control"
                type="password"
                name="mdp"
                id="mdp"
                placeholder="Entrez votre nouveau mot de passe"
                required
            >
        </div>

        <button class="btn btn-clinic btn-submit" type="submit">Réinitialiser le mot de passe</button>
    </form>

    <a href="/" class="auth-footer-link">← Retour à la connexion</a>
    </div>

</body>
</html>
```