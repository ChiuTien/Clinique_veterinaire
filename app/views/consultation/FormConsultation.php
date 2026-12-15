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
     <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/Bootstrap-icon/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>

<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/../include/sidebar.php'; ?>

<main class="page-wrap">

    <header class="page-header">
        <h1>
            <?= $isModification ? 'Modifier une consultation' : 'Nouvelle consultation' ?>
        </h1>
        <p>Renseignez les informations de la consultation vétérinaire.</p>
    </header>

    <section class="clinic-card p-4">

        <?php if (!empty($erreur)): ?>
            <p class="alert-clinic-error"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form
            method="POST"
            action="<?= $isModification
                ? '/consultations/' . (int)$consultation['consultation_id']
                : '/consultations' ?>"
        >
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\app\utils\CsrfToken::value(), ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-group mb-3">
                <label class="form-label" for="animal_id">Animal</label>

                <select class="form-select" name="animal_id" id="animal_id" required>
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

            <div class="form-group mb-3">
                <label class="form-label" for="veterinaire_id">Vétérinaire</label>

                <select class="form-select" name="veterinaire_id" id="veterinaire_id" required>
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

            <div class="form-group mb-3">
                <label class="form-label" for="consultation_date">Date et heure</label>

                <input
                    class="form-control"
                    type="datetime-local"
                    name="consultation_date"
                    id="consultation_date"
                    value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-group mb-3">
                <label class="form-label" for="motif">Motif de consultation</label>

                <textarea
                    class="form-control"
                    name="motif"
                    id="motif"
                    placeholder="Décrivez le motif de la consultation..."
                    required
                ><?= htmlspecialchars($consultation['motif'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="/consultations" class="btn btn-ghost">Annuler</a>

                <button class="btn btn-clinic" type="submit">
                    <?= $isModification ? 'Enregistrer les modifications' : 'Enregistrer' ?>
                </button>
            </div>

        </form>

    </section>
</main>
</body>
</html>
