<?php
$currentUserRole = Flight::app()->get('currentUserRole');
$navigationByRole = [
    'Administrateur' => [
        ['label' => 'Accueil', 'href' => '/accueil'],
        ['label' => 'Dashboard', 'href' => '/dashboard'],
        ['label' => 'Consultations', 'href' => '/consultations'],
    ],
    'Gestionnaire' => [
        ['label' => 'Accueil', 'href' => '/accueil'],
        ['label' => 'Gestionnaire', 'href' => '/gestionnaire'],
        ['label' => 'Nouvelle consultation', 'href' => '/consultations/create'],
    ],
    'Utilisateur' => [
        ['label' => 'Accueil', 'href' => '/accueil'],
        ['label' => 'Mon espace', 'href' => '/utilisateur'],
    ],
];

if (!is_string($currentUserRole) || !isset($navigationByRole[$currentUserRole])) {
    throw new RuntimeException('Rôle utilisateur indisponible pour afficher la navigation.');
}

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
?>
<aside class="clinic-sidebar">
    <a class="clinic-sidebar-brand" href="/accueil">Clinique vétérinaire</a>

    <nav aria-label="Navigation principale">
        <ul>
            <?php foreach ($navigationByRole[$currentUserRole] as $item): ?>
                <?php
                $isActive = $currentPath === $item['href']
                    || (
                        str_starts_with($item['href'], '/consultations')
                        && str_starts_with($currentPath, '/consultations/')
                    );
                ?>
                <li>
                    <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                       <?= $isActive ? 'aria-current="page"' : '' ?>>
                        <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <form class="clinic-sidebar-logout" method="post" action="/logout">
        <button type="submit">Déconnexion</button>
    </form>
</aside>
