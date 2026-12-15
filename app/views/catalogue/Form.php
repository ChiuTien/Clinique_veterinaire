<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$item = $item ?? [];
$isEdit = $item !== [];
$idKeys = ['animaux' => 'animal_id', 'proprietaires' => 'proprietaire_id', 'veterinaires' => 'id'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEdit ? 'Modifier' : 'Ajouter' ?> — <?= $escape($singular) ?></title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/../include/sidebar.php'; ?>
<main class="page-wrap">
    <header class="page-header"><h1><?= $isEdit ? 'Modifier' : 'Ajouter' ?> — <?= $escape($singular) ?></h1></header>
    <?php if (!empty($erreur)): ?><p class="alert-clinic-error" role="alert"><?= $escape($erreur) ?></p><?php endif; ?>
    <section class="clinic-card p-4">
        <form method="post" action="<?= $isEdit ? '/' . $escape($type) . '/' . (int) $item[$idKeys[$type]] : '/' . $escape($type) ?>">
            <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
            <?php if ($type === 'animaux'): ?>
                <div class="mb-3">
                    <label class="form-label" for="animal_nom">Nom</label>
                    <input class="form-control" id="animal_nom" name="animal_nom" maxlength="100" value="<?= $escape($item['animal_nom'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="animal_categorie">Espèce / catégorie</label>
                    <input class="form-control" id="animal_categorie" name="animal_categorie" maxlength="60" value="<?= $escape($item['animal_categorie'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="proprietaire_id">Propriétaire</label>
                    <select class="form-select" id="proprietaire_id" name="proprietaire_id" required>
                        <option value="">Sélectionnez un propriétaire</option>
                        <?php foreach ($proprietaires as $owner): ?>
                            <option value="<?= (int) $owner['proprietaire_id'] ?>" <?= (int) ($item['proprietaire_id'] ?? 0) === (int) $owner['proprietaire_id'] ? 'selected' : '' ?>>
                                <?= $escape($owner['proprietaire_nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php elseif ($type === 'proprietaires'): ?>
                <div class="mb-3">
                    <label class="form-label" for="proprietaire_nom">Nom</label>
                    <input class="form-control" id="proprietaire_nom" name="proprietaire_nom" maxlength="150" value="<?= $escape($item['proprietaire_nom'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="proprietaire_adresse">Adresse</label>
                    <input class="form-control" id="proprietaire_adresse" name="proprietaire_adresse" value="<?= $escape($item['proprietaire_adresse'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="proprietaire_telephone">Téléphone</label>
                    <input class="form-control" id="proprietaire_telephone" name="proprietaire_telephone" value="<?= $escape($item['proprietaire_telephone'] ?? '') ?>">
                </div>
            <?php else: ?>
                <div class="mb-3">
                    <label class="form-label" for="veterinaire_nom">Nom</label>
                    <input class="form-control" id="veterinaire_nom" name="veterinaire_nom" maxlength="150" value="<?= $escape($item['veterinaire_nom'] ?? '') ?>" required>
                </div>
            <?php endif; ?>
            <button class="btn btn-clinic" type="submit">Enregistrer</button>
            <a class="btn btn-ghost" href="/<?= $escape($type) ?>">Annuler</a>
        </form>
    </section>
</main>
</body>
</html>
