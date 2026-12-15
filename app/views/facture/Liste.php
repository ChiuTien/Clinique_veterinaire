<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$isStaff = $isStaff ?? false;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Factures</title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/../include/sidebar.php'; ?>
<main class="page-wrap">
    <header class="page-header"><h1>Factures</h1><p>Factures émises après les consultations.</p></header>
    <?php if (!empty($erreur)): ?><p class="alert-clinic-error" role="alert"><?= $escape($erreur) ?></p><?php endif; ?>
    <section class="clinic-card p-3">
        <div class="table-responsive">
            <table class="table table-clinic align-middle mb-0">
                <thead><tr><th>N°</th><th>Date</th><th>Animal</th><th>Client</th><th>Montant</th><th>État</th><th></th></tr></thead>
                <tbody>
                <?php if (empty($factures)): ?>
                    <tr><td colspan="7" class="text-center p-4">Aucune facture émise.</td></tr>
                <?php else: foreach ($factures as $invoice): ?>
                    <tr>
                        <td>#<?= (int) $invoice['facture_id'] ?></td>
                        <td><?= $escape((new DateTimeImmutable($invoice['created_at']))->format('d/m/Y')) ?></td>
                        <td><?= $escape($invoice['animal_nom']) ?></td>
                        <td><?= $escape($invoice['proprietaire_nom']) ?></td>
                        <td><?= number_format(((int) $invoice['total_centimes']) / 100, 2, ',', ' ') ?> €</td>
                        <td><?= $invoice['statut'] === 'payee' ? 'Payée' : 'À régler' ?></td>
                        <td><a class="btn btn-sm btn-outline-clinic" href="/factures/<?= (int) $invoice['facture_id'] ?>">Détail</a></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <?php if ($isStaff): ?>
        <p class="small text-muted-clinic mt-3">Le statut « Payée » est enregistré par le personnel après vérification effective du règlement.</p>
    <?php endif; ?>
</main>
</body>
</html>
