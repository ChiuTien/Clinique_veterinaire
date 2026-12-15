<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$stats = $dashboard['stats'];
$monthly = $dashboard['monthly'];
$maxRevenue = max(array_map(
    static fn(array $month): int => (int) $month['revenue_centimes'],
    $monthly ?: [['revenue_centimes' => 0]]
));
$statusLabels = [
    'en_attente' => 'En attente',
    'confirmee' => 'Confirmée',
    'annulee' => 'Annulée',
    'terminee' => 'Terminée',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — Clinique vétérinaire</title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/include/sidebar.php'; ?>
<main class="page-wrap">
    <header class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div><h1>Tableau de bord</h1><p>Activité réelle de la clinique sur la période choisie.</p></div>
        <a class="btn btn-outline-clinic" href="/utilisateurs">Gérer les utilisateurs</a>
    </header>

    <?php if (!empty($erreur)): ?><p class="alert-clinic-error" role="alert"><?= $escape($erreur) ?></p><?php endif; ?>
    <form class="clinic-card p-3 mb-4 row g-3 align-items-end" method="get" action="/dashboard">
        <div class="col-sm-5">
            <label class="form-label" for="from">Du</label>
            <input class="form-control" type="date" id="from" name="from" value="<?= $escape($from) ?>" required>
        </div>
        <div class="col-sm-5">
            <label class="form-label" for="to">Au</label>
            <input class="form-control" type="date" id="to" name="to" value="<?= $escape($to) ?>" required>
        </div>
        <div class="col-sm-2"><button class="btn btn-clinic w-100" type="submit">Appliquer</button></div>
    </form>

    <section class="row g-3 mb-4" aria-label="Indicateurs">
        <article class="col-12 col-sm-6 col-xl-3"><div class="clinic-card p-3 h-100">
            <h2 class="h6">Règlements confirmés</h2>
            <p class="fs-3 fw-bold mb-0"><?= number_format(((int) $stats['revenue_centimes']) / 100, 2, ',', ' ') ?> €</p>
            <small class="text-muted-clinic">sur la période</small>
        </div></article>
        <article class="col-12 col-sm-6 col-xl-3"><div class="clinic-card p-3 h-100">
            <h2 class="h6">Rendez-vous aujourd'hui</h2>
            <p class="fs-3 fw-bold mb-0"><?= (int) $stats['reservations_today'] ?></p>
            <a href="/reservations">Voir les réservations</a>
        </div></article>
        <article class="col-12 col-sm-6 col-xl-3"><div class="clinic-card p-3 h-100">
            <h2 class="h6">Demandes à traiter</h2>
            <p class="fs-3 fw-bold mb-0"><?= (int) $stats['reservations_pending'] ?></p>
            <a href="/reservations">Confirmer les rendez-vous</a>
        </div></article>
        <article class="col-12 col-sm-6 col-xl-3"><div class="clinic-card p-3 h-100">
            <h2 class="h6">Consultations / factures impayées</h2>
            <p class="fs-3 fw-bold mb-0"><?= (int) $stats['consultations'] ?> / <?= (int) $stats['invoices_pending'] ?></p>
            <a href="/factures">Gérer les factures</a>
        </div></article>
    </section>

    <section class="clinic-card p-4 mb-4">
        <h2 class="h4">Évolution des règlements par mois</h2>
        <?php if (empty($monthly)): ?>
            <p class="text-muted-clinic">Aucune facture sur cette période.</p>
        <?php else: ?>
            <div class="d-flex align-items-end gap-3 overflow-auto">
                <?php foreach ($monthly as $month): ?>
                    <?php $value = (int) $month['revenue_centimes']; ?>
                    <div class="text-center flex-grow-1">
                        <progress class="w-100" max="<?= max(1, $maxRevenue) ?>" value="<?= $value ?>"
                                  aria-label="<?= $escape($month['period']) ?> : <?= number_format($value / 100, 2, ',', ' ') ?> euros"></progress>
                        <small class="d-block mt-2"><?= $escape($month['period']) ?></small>
                        <small><?= number_format($value / 100, 0, ',', ' ') ?> €</small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="clinic-card p-3">
        <h2 class="h4">Réservations récentes</h2>
        <div class="table-responsive">
            <table class="table table-clinic align-middle mb-0">
                <thead><tr><th>Date</th><th>Animal</th><th>Propriétaire</th><th>Vétérinaire</th><th>Statut</th></tr></thead>
                <tbody>
                <?php if (empty($dashboard['reservations'])): ?>
                    <tr><td colspan="5" class="text-center p-4">Aucune réservation enregistrée.</td></tr>
                <?php else: foreach ($dashboard['reservations'] as $reservation): ?>
                    <tr>
                        <td><?= $escape((new DateTimeImmutable($reservation['reservation_date']))->format('d/m/Y H:i')) ?></td>
                        <td><?= $escape($reservation['animal_nom']) ?></td>
                        <td><?= $escape($reservation['proprietaire_nom']) ?></td>
                        <td><?= $escape($reservation['veterinaire_nom']) ?></td>
                        <td><?= $escape($statusLabels[$reservation['statut']] ?? $reservation['statut']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
