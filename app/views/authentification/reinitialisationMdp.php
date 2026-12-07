<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reinitialisation mot de passe</title>
</head>
<body>
    <fieldset>
        <legend>Réinitialisation du mot de passe</legend>
        <form method="post" action="/reinitialisationMdp">
            <p>
                <label for="login">Nom d'utilisateur: </label><br>
                <input type="text" name="login" id="login" 
                    placeholder="Entrez votre nom d'utilisateur" required>
            </p>
            <p>
                <label for="mail">Adresse Email: </label><br>
                <input type="email" name="mail" id="mail" 
                    placeholder="Entrez votre adresse email" required>
            </p>
            <p>
                <label for="ancienMdp">Ancien mot de passe: </label><br>
                <input type="password" name="ancienMdp" id="ancienMdp" 
                    placeholder="Entrez votre ancien mot de passe" required>
            </p>
            <p>
                <label for="mdp">Nouveau mot de passe: </label><br>
                <input type="password" name="mdp" id="mdp" 
                    placeholder="Entrez votre nouveau mot de passe" required>
            </p>
            <p>
                <button type="submit">Réinitialiser le mot de passe</button>
            </p>
        </form>
    </fieldset>
</body>
</html>