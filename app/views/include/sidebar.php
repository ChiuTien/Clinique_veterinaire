<?php
$currentUserRole = Flight::app()->get('currentUserRole');
$navigationByRole = [
    'Administrateur' => [
        ['label' => 'Accueil', 'href' => '/accueil'],
        ['label' => 'Dashboard', 'href' => '/dashboard'],
        ['label' => 'Réservations', 'href' => '/reservations'],
        ['label' => 'Consultations', 'href' => '/consultations'],
        ['label' => 'Factures', 'href' => '/factures'],
        ['label' => 'Utilisateurs', 'href' => '/utilisateurs'],
        ['label' => 'Animaux', 'href' => '/animaux'],
        ['label' => 'Propriétaires', 'href' => '/proprietaires'],
        ['label' => 'Vétérinaires', 'href' => '/veterinaires'],
    ],
    'Gestionnaire' => [
        ['label' => 'Accueil', 'href' => '/accueil'],
        ['label' => 'Réservations', 'href' => '/reservations'],
        ['label' => 'Consultations', 'href' => '/consultations'],
        ['label' => 'Factures', 'href' => '/factures'],
        ['label' => 'Utilisateurs', 'href' => '/utilisateurs'],
        ['label' => 'Animaux', 'href' => '/animaux'],
        ['label' => 'Propriétaires', 'href' => '/proprietaires'],
        ['label' => 'Vétérinaires', 'href' => '/veterinaires'],
    ],
    'Utilisateur' => [
        ['label' => 'Accueil', 'href' => '/accueil'],
        ['label' => 'Mes réservations', 'href' => '/reservations'],
        ['label' => 'Mes animaux', 'href' => '/mes-animaux'],
        ['label' => 'Mes factures', 'href' => '/factures'],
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
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\app\utils\CsrfToken::value(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Déconnexion</button>
    </form>
</aside>
<script src="/assets/js/confirm.js" nonce="<?= htmlspecialchars((string) Flight::app()->get('csp_nonce'), ENT_QUOTES, 'UTF-8') ?>" defer></script>
