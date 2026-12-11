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

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #333;
            padding: 35px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .header h1 {
            color: #26364a;
            font-size: 27px;
            margin-bottom: 7px;
        }

        .header p {
            color: #777;
            font-size: 14px;
        }

        .btn-add {
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-add:hover {
            background: #1d4ed8;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .filters {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .filters input,
        .filters select {
            padding: 11px 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .filters input {
            flex: 1;
            min-width: 220px;
        }

        .filters select {
            min-width: 170px;
            background: white;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: #f8fafc;
        }

        th {
            text-align: left;
            padding: 15px 12px;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        .animal-name {
            font-weight: 600;
            color: #26364a;
        }

        .animal-category {
            color: #888;
            font-size: 12px;
            margin-top: 4px;
        }

        .motif {
            max-width: 200px;
            color: #666;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions a {
            text-decoration: none;
            padding: 7px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-view {
            background: #e0f2fe;
            color: #0369a1;
        }

        .btn-edit {
            background: #fef3c7;
            color: #92400e;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #888;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Consultations</h1>
            <p>Consultez et gérez les consultations vétérinaires.</p>
        </div>

        <a href="/consultations/create" class="btn-add">
            + Nouvelle consultation
        </a>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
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
                            <td colspan="6" class="empty">Aucune consultation enregistrée.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($consultations as $consultation): ?>
                            <?php $id = (int) $consultation['consultation_id']; ?>
                            <tr>
                                <td>
                                    <div class="animal-name"><?= $escape($consultation['animal_nom']) ?></div>
                                    <div class="animal-category"><?= $escape($consultation['animal_categorie']) ?></div>
                                </td>
                                <td><?= $escape($consultation['proprietaire_nom']) ?></td>
                                <td><?= $escape($consultation['veterinaire_nom']) ?></td>
                                <td><?= (new DateTimeImmutable($consultation['consultation_date']))->format('d/m/Y H:i') ?></td>
                                <td class="motif"><?= $escape($consultation['motif']) ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="/consultations/<?= $id ?>/edit" class="btn-edit">Modifier</a>
                                        <form method="post" action="/consultations/<?= $id ?>/delete" onsubmit="return confirm('Supprimer cette consultation ?');">
                                            <button type="submit" class="btn-delete">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>
