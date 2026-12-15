<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$isGuest = $isGuest ?? false;
$reservation = $reservation ?? [];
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
<body class="bg-clinique <?= $isGuest ? '' : 'has-sidebar' ?>">
<?php if ($isGuest): ?>
    <header class="container py-3 d-flex justify-content-between align-items-center">
        <a class="text-dark fw-bold text-decoration-none" href="/accueil">Clinique vétérinaire</a>
        <a href="/">Se connecter</a>
    </header>
<?php else: ?>
    <?php include __DIR__ . '/../include/sidebar.php'; ?>
<?php endif; ?>
<main class="page-wrap">
    <header class="page-header">
        <h1>Prendre rendez-vous</h1>
        <p>Choisissez l'animal, le vétérinaire et un créneau disponible. La demande doit être confirmée par la clinique.</p>
    </header>
    <?php if (!empty($erreur)): ?><p class="alert-clinic-error" role="alert"><?= $escape($erreur) ?></p><?php endif; ?>
    <?php if (!$isGuest && empty($animaux)): ?>
        <section class="clinic-card p-4">
            <p>Ajoutez d'abord un animal à votre dossier avant de prendre rendez-vous.</p>
            <a class="btn btn-clinic" href="/mes-animaux">Ajouter un animal</a>
        </section>
    <?php else: ?>
        <section class="clinic-card p-4">
            <form method="post" action="/reservations">
                <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                <?php if ($isGuest): ?>
                    <p>Vous pouvez réserver sans créer de compte. Indiquez vos coordonnées et celles de votre animal.</p>
                    <div class="mb-3">
                        <label class="form-label" for="proprietaire_nom">Votre nom</label>
                        <input class="form-control" type="text" name="proprietaire_nom" id="proprietaire_nom"
                               maxlength="100" value="<?= $escape($reservation['proprietaire_nom'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="proprietaire_telephone">Votre téléphone</label>
                        <input class="form-control" type="tel" name="proprietaire_telephone" id="proprietaire_telephone"
                               maxlength="30" value="<?= $escape($reservation['proprietaire_telephone'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="animal_nom">Nom de l'animal</label>
                        <input class="form-control" type="text" name="animal_nom" id="animal_nom"
                               maxlength="100" value="<?= $escape($reservation['animal_nom'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="animal_categorie">Espèce / catégorie</label>
                        <input class="form-control" type="text" name="animal_categorie" id="animal_categorie"
                               maxlength="60" value="<?= $escape($reservation['animal_categorie'] ?? '') ?>" required>
                    </div>
                <?php else: ?>
                    <div class="mb-3">
                        <label class="form-label" for="animal_id">Animal</label>
                        <select class="form-select" name="animal_id" id="animal_id" required>
                            <option value="">Sélectionnez un animal</option>
                            <?php foreach ($animaux as $animal): ?>
                                <option value="<?= (int) $animal['animal_id'] ?>"
                                    <?= (int) ($reservation['animal_id'] ?? 0) === (int) $animal['animal_id'] ? 'selected' : '' ?>>
                                    <?= $escape($animal['animal_nom']) ?> (<?= $escape($animal['animal_categorie']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label" for="veterinaire_id">Vétérinaire</label>
                    <select class="form-select" name="veterinaire_id" id="veterinaire_id" required>
                        <option value="">Sélectionnez un vétérinaire</option>
                        <?php foreach ($veterinaires as $veterinaire): ?>
                            <option value="<?= (int) $veterinaire['id'] ?>"
                                <?= (int) ($reservation['veterinaire_id'] ?? 0) === (int) $veterinaire['id'] ? 'selected' : '' ?>>
                                <?= $escape($veterinaire['veterinaire_nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="date">Date et heure</label>
                    <input class="form-control" type="datetime-local" name="date" id="date"
                           min="<?= $escape(date('Y-m-d\TH:i')) ?>"
                           value="<?= $escape($reservation['date'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="motif">Motif de la visite</label>
                    <textarea class="form-control" name="motif" id="motif" maxlength="1000" required><?= $escape($reservation['motif'] ?? '') ?></textarea>
                </div>
                <button class="btn btn-clinic" type="submit">Envoyer la demande</button>
                <a class="btn btn-ghost" href="<?= $isGuest ? '/accueil' : '/reservations' ?>">Retour</a>
            </form>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
