<?php
$consultations = $consultations ?? [];
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des consultations</title>
     <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/Bootstrap-icon/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/theme.css">

</head>

<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/../include/sidebar.php'; ?>

<main class="page-wrap">

    <header class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>Consultations</h1>
            <p>Consultez et gérez les consultations vétérinaires.</p>
        </div>

        <a href="/consultations/create" class="btn btn-clinic">
            + Nouvelle consultation
        </a>
    </header>

    <section class="clinic-card p-3">
        <div class="table-responsive">
            <table class="table table-clinic align-middle mb-0">
                <thead>
                    <tr>
                        <th>Animal</th>
                        <th>Propriétaire</th>
                        <th>Vétérinaire</th>
                        <th>Date</th>
                        <th>Motif</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($consultations === []): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted-clinic p-4">Aucune consultation enregistrée.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($consultations as $consultation): ?>
                            <?php $id = (int) $consultation['consultation_id']; ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= $escape($consultation['animal_nom']) ?></div>
                                    <div class="small text-muted-clinic"><?= $escape($consultation['animal_categorie']) ?></div>
                                </td>
                                <td><?= $escape($consultation['proprietaire_nom']) ?></td>
                                <td><?= $escape($consultation['veterinaire_nom']) ?></td>
                                <td><?= (new DateTimeImmutable($consultation['consultation_date']))->format('d/m/Y H:i') ?></td>
                                <td><?= $escape($consultation['motif']) ?></td>
                                <td>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <a href="/consultations/<?= $id ?>/edit" class="btn btn-sm btn-outline-clinic">Modifier</a>
                                        <form class="d-inline" method="post" action="/consultations/<?= $id ?>/delete" onsubmit="return confirm('Supprimer cette consultation ?');">
                                            <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                            <button type="submit" class="btn btn-sm btn-danger-clinic">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

</main>

</body>
</html>
