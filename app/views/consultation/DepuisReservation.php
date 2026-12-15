<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enregistrer une consultation</title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/../include/sidebar.php'; ?>
<main class="page-wrap">
    <header class="page-header">
        <h1>Consultation de <?= $escape($reservation['animal_nom']) ?></h1>
        <p><?= $escape((new DateTimeImmutable($reservation['reservation_date']))->format('d/m/Y H:i')) ?>
            — <?= $escape($reservation['veterinaire_nom']) ?> — <?= $escape($reservation['motif']) ?></p>
    </header>
    <?php if (!empty($erreur)): ?><p class="alert-clinic-error" role="alert"><?= $escape($erreur) ?></p><?php endif; ?>
    <section class="clinic-card p-4">
        <form method="post" action="/reservations/<?= (int) $reservation['reservation_id'] ?>/consultation">
            <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
            <div class="mb-3">
                <label class="form-label" for="diagnostic">Diagnostic</label>
                <textarea class="form-control" id="diagnostic" name="diagnostic" maxlength="4000" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label" for="notes">Notes / recommandations</label>
                <textarea class="form-control" id="notes" name="notes" maxlength="4000"></textarea>
            </div>
            <button class="btn btn-clinic" type="submit">Enregistrer la consultation</button>
            <a class="btn btn-ghost" href="/reservations">Retour</a>
        </form>
    </section>
</main>
</body>
</html>
