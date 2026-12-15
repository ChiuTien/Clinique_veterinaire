<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$isAdmin = Flight::app()->get('currentUserRole') === 'Administrateur';
$messages = [
    'role' => 'Le rôle a été mis à jour.',
    'suppression' => 'Le compte a été supprimé.',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des utilisateurs</title>
    <link rel="stylesheet" href="/assets/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body class="bg-clinique has-sidebar">
<?php include __DIR__ . '/include/sidebar.php'; ?>
<main class="page-wrap">
    <header class="page-header"><h1>Gestion des utilisateurs</h1><p>Comptes inscrits et rôles d'accès.</p></header>
    <?php if (isset($messages[$succes ?? ''])): ?><p class="alert-clinic-success" role="status"><?= $escape($messages[$succes]) ?></p><?php endif; ?>
    <?php if (!empty($erreur)): ?><p class="alert-clinic-error" role="alert"><?= $escape($erreur) ?></p><?php endif; ?>
    <section class="clinic-card p-3">
        <div class="table-responsive">
            <table class="table table-clinic align-middle mb-0">
                <thead><tr><th>Compte</th><th>Courriel</th><th>Rôle</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($utilisateurs as $utilisateur): ?>
                    <tr>
                        <td><?= $escape($utilisateur['login']) ?></td>
                        <td><?= $escape($utilisateur['email']) ?></td>
                        <td><?= $escape($utilisateur['role_libelle'] ?? 'Non défini') ?></td>
                        <td>
                            <?php if ($isAdmin): ?>
                                <form method="post" action="/utilisateurs/<?= (int) $utilisateur['id'] ?>/role" class="d-flex gap-2">
                                    <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                    <label class="visually-hidden" for="role-<?= (int) $utilisateur['id'] ?>">Rôle</label>
                                    <select class="form-select form-select-sm" id="role-<?= (int) $utilisateur['id'] ?>" name="role_id">
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= (int) $role['id'] ?>" <?= (int) $utilisateur['role'] === (int) $role['id'] ? 'selected' : '' ?>>
                                                <?= $escape($role['libelle']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-sm btn-outline-clinic" type="submit">Modifier</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($isAdmin || (int) $utilisateur['role'] === 3): ?>
                                <form method="post" action="/utilisateurs/<?= (int) $utilisateur['id'] ?>/supprimer"
                                      data-confirm="Supprimer ce compte ?" class="mt-2">
                                    <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                    <button class="btn btn-sm btn-danger-clinic" type="submit">Supprimer le compte</button>
                                </form>
                            <?php elseif (!$isAdmin): ?>
                                <span class="text-muted-clinic small">Suppression réservée à l'administrateur</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($utilisateurs)): ?>
                    <tr><td colspan="4" class="text-center p-4">Aucun utilisateur enregistré.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
