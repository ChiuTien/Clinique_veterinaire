<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes animaux</title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/../include/sidebar.php'; ?>
<main class="page-wrap">
    <header class="page-header"><h1>Mes animaux</h1><p>Ajoutez vos animaux au dossier de la clinique.</p></header>
    <?php if (!empty($erreur)): ?><p class="alert-clinic-error" role="alert"><?= $escape($erreur) ?></p><?php endif; ?>
    <?php if (!empty($succes)): ?><p class="alert-clinic-success" role="status">L'animal a été ajouté à votre dossier.</p><?php endif; ?>
    <section class="clinic-card p-4 mb-4">
        <h2 class="h4">Ajouter un animal</h2>
        <form method="post" action="/mes-animaux">
            <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
            <div class="mb-3">
                <label class="form-label" for="nom">Nom</label>
                <input class="form-control" id="nom" name="nom" maxlength="100" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="categorie">Espèce / catégorie</label>
                <input class="form-control" id="categorie" name="categorie" maxlength="60" placeholder="Chien, chat, etc." required>
            </div>
            <button class="btn btn-clinic" type="submit">Enregistrer</button>
        </form>
    </section>
    <section class="clinic-card p-3">
        <h2 class="h4">Animaux enregistrés</h2>
        <?php if (empty($animaux)): ?>
            <p>Aucun animal enregistré.</p>
        <?php else: ?>
            <ul class="mb-0">
                <?php foreach ($animaux as $animal): ?>
                    <li><?= $escape($animal['animal_nom']) ?> — <?= $escape($animal['animal_categorie']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
