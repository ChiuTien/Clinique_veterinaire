<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
</head>
<body>
    <fieldset>
        <legend>Connexion</legend>
        <p>Veuillez entrer vos informations de connexion :</p>
        <form>
            <p>
                <label for="username">Nom d'utilisateur :</label><br>
                <input type="text" name="username" required>
            </p>
            <p>
                <label for="password">Mot de passe :</label><br>
                <input type="password" name="password" required>
            </p>
            <p>
                <button type="submit">Se connecter</button>
            </p>
        </form>
    </fieldset>
    <a href="/inscription">S'inscrire</a>
</body>
</html>