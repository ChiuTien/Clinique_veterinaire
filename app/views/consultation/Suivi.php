<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$factureExiste = !empty($consultation['facture_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consultation et traitements</title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/../include/sidebar.php'; ?>
<main class="page-wrap">
    <header class="page-header">
        <h1>Consultation — <?= $escape($consultation['animal_nom']) ?></h1>
        <p><?= $escape((new DateTimeImmutable($consultation['consultation_date']))->format('d/m/Y H:i')) ?>
            — <?= $escape($consultation['veterinaire_nom']) ?></p>
    </header>
    <?php if (!empty($erreur)): ?><p class="alert-clinic-error" role="alert"><?= $escape($erreur) ?></p><?php endif; ?>
    <section class="clinic-card p-4 mb-4">
        <h2 class="h4">Diagnostic</h2>
        <p><?= nl2br($escape($consultation['diagnostic'])) ?></p>
        <?php if ($consultation['notes'] !== ''): ?>
            <h3 class="h5">Recommandations</h3><p><?= nl2br($escape($consultation['notes'])) ?></p>
        <?php endif; ?>
    </section>
    <section class="clinic-card p-4 mb-4">
        <h2 class="h4">Traitements et honoraires</h2>
        <?php if (empty($consultation['traitements'])): ?>
            <p>Aucun traitement ajouté.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($consultation['traitements'] as $treatment): ?>
                    <li><?= $escape($treatment['description']) ?> —
                        <?= number_format(((int) $treatment['prix_centimes']) / 100, 2, ',', ' ') ?> €</li>
                <?php endforeach; ?>
            </ul>
            <p class="fw-bold">Total des traitements :
                <?= number_format(array_sum(array_column($consultation['traitements'], 'prix_centimes')) / 100, 2, ',', ' ') ?> €</p>
        <?php endif; ?>

        <?php if (!$factureExiste): ?>
            <form method="post" action="/consultations/<?= (int) $consultation['consultation_id'] ?>/traitements">
                <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                <div class="mb-3">
                    <label class="form-label" for="description">Acte / traitement</label>
                    <input class="form-control" id="description" name="description" maxlength="500" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="prix">Montant (€)</label>
                    <input class="form-control" type="number" id="prix" name="prix" min="0" max="1000000" step="0.01" required>
                </div>
                <button class="btn btn-outline-clinic" type="submit">Ajouter le traitement</button>
            </form>
            <?php if (!empty($consultation['traitements'])): ?>
                <form method="post" action="/consultations/<?= (int) $consultation['consultation_id'] ?>/facture" class="mt-3">
                    <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                    <button class="btn btn-clinic" type="submit">Créer la facture</button>
                </form>
            <?php endif; ?>
        <?php else: ?>
            <p class="alert-clinic-info">Facture créée :
                <a href="/factures/<?= (int) $consultation['facture_id'] ?>">ouvrir la facture #<?= (int) $consultation['facture_id'] ?></a>
            </p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
