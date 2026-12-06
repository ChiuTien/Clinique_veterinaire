<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>
    <form action="#" method="post">
        <fieldset>
            <legend>Inscription</legend>
            <p>
                <label for="log">Login: </label><br>
                <input type="text" name="log" id="log" required>
            </p>
            <p>
                <label for="mdp">Mot de passe: </label><br>
                <input type="password" name="mdp" id="mdp" required>
            </p>
            <p>
                <label for="mail">Addresse Email: </label><br>
                <input type="email" name="mail" id="mail">
            </p>
            <p>
                <button type="submit">S'inscrire</button>
            </p>
        </fieldset>
    </form>
    <a href="/">Retour</a>
</body>
</html>