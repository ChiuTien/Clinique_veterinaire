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
    <?php if (!empty($succes)): ?><p class="alert-clinic-success" role="status">Les modifications ont été enregistrées.</p><?php endif; ?>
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
            <div class="table-responsive">
            <table class="table table-clinic align-middle mb-0">
                <thead><tr><th>Nom</th><th>Espèce</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($animaux as $animal): ?>
                    <tr>
                        <td colspan="3">
                            <form method="post" action="/mes-animaux/<?= (int) $animal['animal_id'] ?>" class="row g-2 align-items-end">
                                <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                <div class="col-md-4">
                                    <label class="form-label" for="nom-<?= (int) $animal['animal_id'] ?>">Nom</label>
                                    <input class="form-control" id="nom-<?= (int) $animal['animal_id'] ?>" name="nom" maxlength="100" value="<?= $escape($animal['animal_nom']) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="categorie-<?= (int) $animal['animal_id'] ?>">Espèce</label>
                                    <input class="form-control" id="categorie-<?= (int) $animal['animal_id'] ?>" name="categorie" maxlength="60" value="<?= $escape($animal['animal_categorie']) ?>" required>
                                </div>
                                <div class="col-md-4 d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-clinic" type="submit">Modifier</button>
                                    <button class="btn btn-sm btn-danger-clinic" type="submit" form="delete-<?= (int) $animal['animal_id'] ?>">Supprimer</button>
                                </div>
                            </form>
                            <form id="delete-<?= (int) $animal['animal_id'] ?>" method="post" action="/mes-animaux/<?= (int) $animal['animal_id'] ?>/delete"
                                  onsubmit="return confirm('Supprimer cet animal ?');">
                                <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
