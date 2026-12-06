<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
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
                <input type="password" name="password" id="password" 
                value="<?=htmlspecialchars($password ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </p>
            <p>
                <button type="submit">Se connecter</button>
            </p>
        </form>
    </fieldset>
    <a href="/inscription">S'inscrire</a>
</body>
</html>