<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>
    <?php if(!empty($erreur)): ?>
        <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form action="/inscription" method="post">
        <fieldset>
            <legend>Inscription</legend>
            <p>
                <label for="log">Nom d'utilisateur: </label><br>
                <input type="text" name="log" id="log" v
                    alue="<?= htmlspecialchars($log ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </p>
            <p>
                <label for="mdp">Mot de passe: </label><br>
                <input type="password" name="mdp" id="mdp" 
                    value="<?= htmlspecialchars($mdp ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </p>
            <p>
                <label for="mail">Addresse Email: </label><br>
                <input type="email" name="mail" id="mail" 
                    value="<?= htmlspecialchars($mail ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </p>
            <p>
                <button type="submit">S'inscrire</button>
            </p>
        </fieldset>
    </form>
    <a href="/">Retour</a>
</body>
</html>