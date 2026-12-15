<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prendre rendez-vous</title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/../include/sidebar.php'; ?>
<main class="page-wrap">
    <header class="page-header">
        <h1>Prendre rendez-vous</h1>
        <p>Choisissez l'animal, le vétérinaire et un créneau disponible.</p>
    </header>
    <?php if (!empty($erreur)): ?><p class="alert-clinic-error" role="alert"><?= $escape($erreur) ?></p><?php endif; ?>
    <?php if (empty($animaux)): ?>
        <section class="clinic-card p-4">
            <p>Ajoutez d'abord un animal à votre dossier avant de prendre rendez-vous.</p>
            <a class="btn btn-clinic" href="/mes-animaux">Ajouter un animal</a>
        </section>
    <?php else: ?>
        <section class="clinic-card p-4">
            <form method="post" action="/reservations">
                <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                <div class="mb-3">
                    <label class="form-label" for="animal_id">Animal</label>
                    <select class="form-select" name="animal_id" id="animal_id" required>
                        <option value="">Sélectionnez un animal</option>
                        <?php foreach ($animaux as $animal): ?>
                            <option value="<?= (int) $animal['animal_id'] ?>">
                                <?= $escape($animal['animal_nom']) ?> (<?= $escape($animal['animal_categorie']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="veterinaire_id">Vétérinaire</label>
                    <select class="form-select" name="veterinaire_id" id="veterinaire_id" required>
                        <option value="">Sélectionnez un vétérinaire</option>
                        <?php foreach ($veterinaires as $veterinaire): ?>
                            <option value="<?= (int) $veterinaire['id'] ?>"><?= $escape($veterinaire['veterinaire_nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="date">Date et heure</label>
                    <input class="form-control" type="datetime-local" name="date" id="date" min="<?= $escape(date('Y-m-d\TH:i')) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="motif">Motif de la visite</label>
                    <textarea class="form-control" name="motif" id="motif" maxlength="1000" required></textarea>
                </div>
                <button class="btn btn-clinic" type="submit">Envoyer la demande</button>
                <a class="btn btn-ghost" href="/reservations">Retour</a>
            </form>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
