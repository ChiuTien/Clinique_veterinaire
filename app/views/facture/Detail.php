<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Facture #<?= (int) $facture['facture_id'] ?></title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/../include/sidebar.php'; ?>
<main class="page-wrap">
    <header class="page-header">
        <h1>Facture #<?= (int) $facture['facture_id'] ?></h1>
        <p>Consultation du <?= $escape((new DateTimeImmutable($facture['consultation_date']))->format('d/m/Y')) ?></p>
    </header>
    <section class="clinic-card p-4">
        <dl class="row">
            <dt class="col-sm-3">Client</dt><dd class="col-sm-9"><?= $escape($facture['proprietaire_nom']) ?></dd>
            <dt class="col-sm-3">Animal</dt><dd class="col-sm-9"><?= $escape($facture['animal_nom']) ?></dd>
            <dt class="col-sm-3">Vétérinaire</dt><dd class="col-sm-9"><?= $escape($facture['veterinaire_nom']) ?></dd>
            <dt class="col-sm-3">État du règlement</dt>
            <dd class="col-sm-9"><?= $facture['statut'] === 'payee' ? 'Payée — règlement confirmé par la clinique' : 'À régler' ?></dd>
        </dl>
        <div class="table-responsive">
            <table class="table table-clinic">
                <thead><tr><th>Acte / traitement</th><th class="text-end">Montant</th></tr></thead>
                <tbody>
                <?php foreach ($facture['lignes'] as $line): ?>
                    <tr>
                        <td><?= $escape($line['description']) ?></td>
                        <td class="text-end"><?= number_format(((int) $line['prix_centimes']) / 100, 2, ',', ' ') ?> €</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot><tr class="fw-bold"><td>Total</td><td class="text-end">
                    <?= number_format(((int) $facture['total_centimes']) / 100, 2, ',', ' ') ?> €
                </td></tr></tfoot>
            </table>
        </div>
        <?php if ($isStaff && $facture['statut'] === 'en_attente'): ?>
            <form method="post" action="/factures/<?= (int) $facture['facture_id'] ?>/confirmer-paiement">
                <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                <div class="mb-3">
                    <label class="form-label" for="mode">Mode de règlement reçu</label>
                    <select class="form-select" name="mode" id="mode" required>
                        <option value="Espèces">Espèces</option><option value="Carte">Carte</option>
                        <option value="Virement">Virement</option><option value="Chèque">Chèque</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="reference">Référence (facultatif)</label>
                    <input class="form-control" id="reference" name="reference" maxlength="100">
                </div>
                <button class="btn btn-clinic" type="submit">Confirmer le règlement reçu</button>
            </form>
            <p class="small text-muted-clinic mt-2">Cette action enregistre une confirmation manuelle et ne débite aucun moyen de paiement.</p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
