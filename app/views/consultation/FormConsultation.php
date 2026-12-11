<?php
$isModification = !empty($consultation);

$date = $consultation['consultation_date'] ?? '';
if ($date !== '') {
    $date = date('Y-m-d\TH:i', strtotime($date));
}

$animalSelectionne = $consultation['animal_id'] ?? '';
$veterinaireSelectionne = $consultation['veterinaire_id'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isModification ? 'Modifier' : 'Nouvelle' ?> consultation</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            padding: 40px 20px;
            color: #333;
        }

        .container {
            max-width: 700px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        h1 {
            color: #26364a;
            margin-bottom: 8px;
        }

        .header p {
            color: #888;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #374151;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
        }

        button, .btn-back {
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        button {
            background: #2563eb;
            color: white;
        }

        button:hover {
            background: #1d4ed8;
        }

        .btn-back {
            background: #eee;
            color: #555;
        }

        @media(max-width: 500px) {
            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>
            <?= $isModification ? 'Modifier une consultation' : 'Nouvelle consultation' ?>
        </h1>
        <p>Renseignez les informations de la consultation vétérinaire.</p>
    </div>

    <div class="card">

        <?php if (!empty($erreur)): ?>
            <p class="error">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form
            method="POST"
            action="<?= $isModification
                ? '/consultations/' . (int)$consultation['consultation_id']
                : '/consultations' ?>"
        >
            <div class="form-group">
                <label for="animal_id">Animal</label>

                <select name="animal_id" id="animal_id" required>
                    <option value="">Sélectionner un animal</option>

                    <?php if (empty($animaux)): ?>
                        <option value="" disabled>Aucun animal enregistré</option>
                    <?php endif; ?>

                    <?php foreach (($animaux ?? []) as $animal): ?>
                        <option
                            value="<?= (int)$animal['animal_id'] ?>"
                            <?= $animalSelectionne == $animal['animal_id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($animal['animal_nom'], ENT_QUOTES, 'UTF-8') ?>
                            -
                            <?= htmlspecialchars($animal['animal_categorie'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="veterinaire_id">Vétérinaire</label>

                <select name="veterinaire_id" id="veterinaire_id" required>
                    <option value="">Sélectionner un vétérinaire</option>

                    <?php if (empty($veterinaires)): ?>
                        <option value="" disabled>Aucun vétérinaire enregistré</option>
                    <?php endif; ?>

                    <?php foreach (($veterinaires ?? []) as $veterinaire): ?>
                        <option
                            value="<?= (int)$veterinaire['id'] ?>"
                            <?= $veterinaireSelectionne == $veterinaire['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($veterinaire['veterinaire_nom'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="consultation_date">Date et heure</label>

                <input
                    type="datetime-local"
                    name="consultation_date"
                    id="consultation_date"
                    value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="motif">Motif de consultation</label>

                <textarea
                    name="motif"
                    id="motif"
                    placeholder="Décrivez le motif de la consultation..."
                    required
                ><?= htmlspecialchars($consultation['motif'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="buttons">
                <a href="/consultations" class="btn-back">Annuler</a>

                <button type="submit">
                    <?= $isModification ? 'Enregistrer les modifications' : 'Enregistrer' ?>
                </button>
            </div>

        </form>

    </div>
</div>
</body>
</html>
