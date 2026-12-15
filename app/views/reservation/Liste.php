<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$isStaff = $isStaff ?? false;
$statuts = [
    'en_attente' => 'En attente',
    'confirmee' => 'Confirmée',
    'annulee' => 'Annulée',
    'terminee' => 'Consultation terminée',
];
$messages = [
    'reservation' => 'Votre demande de réservation a été envoyée.',
    'annulation' => 'La réservation a été annulée.',
    'confirmation' => 'La réservation est confirmée.',
    'consultation' => 'La consultation a été enregistrée.',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Réservations - Clinique vétérinaire</title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/../include/sidebar.php'; ?>
<main class="page-wrap">
    <header class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>Réservations</h1>
            <p>Suivez les rendez-vous et leur avancement jusqu'à la consultation.</p>
        </div>
        <?php if (!$isStaff): ?>
            <a class="btn btn-clinic" href="/reservations/create">Prendre rendez-vous</a>
        <?php endif; ?>
    </header>

    <?php if (isset($messages[$succes ?? ''])): ?>
        <p class="alert-clinic-success" role="status"><?= $escape($messages[$succes]) ?></p>
    <?php endif; ?>
    <?php if (!empty($erreur)): ?>
        <p class="alert-clinic-error" role="alert"><?= $escape($erreur) ?></p>
    <?php endif; ?>

    <section class="clinic-card p-3">
        <div class="table-responsive">
            <table class="table table-clinic align-middle mb-0">
                <thead><tr>
                    <th>Rendez-vous</th><th>Animal / propriétaire</th><th>Vétérinaire</th>
                    <th>Motif</th><th>État</th><th>Parcours</th><th>Actions</th>
                </tr></thead>
                <tbody>
                <?php if (empty($reservations)): ?>
                    <tr><td colspan="7" class="text-center p-4">Aucune réservation pour le moment.</td></tr>
                <?php else: foreach ($reservations as $reservation): ?>
                    <?php $id = (int) $reservation['reservation_id']; ?>
                    <tr>
                        <td><?= $escape((new DateTimeImmutable($reservation['reservation_date']))->format('d/m/Y H:i')) ?></td>
                        <td>
                            <strong><?= $escape($reservation['animal_nom']) ?></strong>
                            <div class="small text-muted-clinic"><?= $escape($reservation['proprietaire_nom']) ?></div>
                        </td>
                        <td><?= $escape($reservation['veterinaire_nom']) ?></td>
                        <td><?= $escape($reservation['motif']) ?></td>
                        <td><?= $escape($statuts[$reservation['statut']] ?? $reservation['statut']) ?></td>
                        <td>
                            <?php if (!empty($reservation['facture_id'])): ?>
                                <a href="/factures/<?= (int) $reservation['facture_id'] ?>">Facture #<?= (int) $reservation['facture_id'] ?></a>
                            <?php elseif (!empty($reservation['consultation_id'])): ?>
                                <a href="/consultations/<?= (int) $reservation['consultation_id'] ?>/suivi">Traitements</a>
                            <?php elseif ($reservation['statut'] === 'confirmee' && $isStaff): ?>
                                <a href="/reservations/<?= $id ?>/consultation">Enregistrer la consultation</a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($isStaff && in_array($reservation['statut'], ['en_attente', 'confirmee'], true)): ?>
                                <?php if ($reservation['statut'] === 'en_attente'): ?>
                                    <form method="post" action="/reservations/<?= $id ?>/confirmer" class="d-inline">
                                        <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                        <button class="btn btn-sm btn-outline-clinic" type="submit">Confirmer</button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" action="/reservations/<?= $id ?>/refuser" class="d-inline"
                                      data-confirm="Annuler cette réservation ?">
                                    <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                    <button class="btn btn-sm btn-danger-clinic" type="submit">Annuler</button>
                                </form>
                            <?php elseif (!$isStaff && $reservation['statut'] === 'en_attente'): ?>
                                <form method="post" action="/reservations/<?= $id ?>/annuler">
                                    <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                    <button class="btn btn-sm btn-danger-clinic" type="submit">Annuler</button>
                                </form>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
