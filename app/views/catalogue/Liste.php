<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$columns = [
    'animaux' => [
        ['Nom', 'animal_nom'],
        ['Espèce', 'animal_categorie'],
        ['Propriétaire', 'proprietaire_nom'],
    ],
    'proprietaires' => [
        ['Nom', 'proprietaire_nom'],
        ['Adresse', 'proprietaire_adresse'],
        ['Téléphone', 'proprietaire_telephone'],
    ],
    'veterinaires' => [
        ['Nom', 'veterinaire_nom'],
    ],
];
$idKeys = ['animaux' => 'animal_id', 'proprietaires' => 'proprietaire_id', 'veterinaires' => 'id'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($title) ?></title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/../include/sidebar.php'; ?>
<main class="page-wrap">
    <header class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div><h1><?= $escape($title) ?></h1><p>Gérez les données de référence de la clinique.</p></div>
        <a class="btn btn-clinic" href="/<?= $escape($type) ?>/create">Ajouter</a>
    </header>
    <?php if (!empty($erreur)): ?><p class="alert-clinic-error" role="alert"><?= $escape($erreur) ?></p><?php endif; ?>
    <?php if (!empty($succes)): ?><p class="alert-clinic-success" role="status">Les modifications ont été enregistrées.</p><?php endif; ?>
    <section class="clinic-card p-3">
        <div class="table-responsive">
            <table class="table table-clinic align-middle mb-0">
                <thead><tr>
                    <?php foreach ($columns[$type] as [$label]): ?><th><?= $escape($label) ?></th><?php endforeach; ?>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                <?php if (empty($records)): ?>
                    <tr><td colspan="<?= count($columns[$type]) + 1 ?>" class="text-center p-4">Aucun enregistrement.</td></tr>
                <?php else: foreach ($records as $record): $id = (int) $record[$idKeys[$type]]; ?>
                    <tr>
                        <?php foreach ($columns[$type] as [, $key]): ?><td><?= $escape($record[$key] ?? '') ?></td><?php endforeach; ?>
                        <td>
                            <a class="btn btn-sm btn-outline-clinic" href="/<?= $escape($type) ?>/<?= $id ?>/edit">Modifier</a>
                            <form method="post" action="/<?= $escape($type) ?>/<?= $id ?>/delete" class="d-inline"
                                  onsubmit="return confirm('Supprimer cet élément ?');">
                                <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                <button class="btn btn-sm btn-danger-clinic" type="submit">Supprimer</button>
                            </form>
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
