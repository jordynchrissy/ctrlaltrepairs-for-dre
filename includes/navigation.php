
<?php

// Navigation pages and their destinations
$navigation = [
    'Home'         => ['index.php', '⌂'],
    'Services'     => ['services.php', '▤'],
    'Appointments' => ['appointments.php', '▦'],
    'Dashboard'    => ['dashboard.php', '▥'],
    'SYSTEM X'     => ['systemx.php', '▣'],
    'About'        => ['about.php', 'ⓘ'],
    'Contact'      => ['contact.php', '✉'],
    'Settings'     => ['settings.php', '⚙'],
    'My Account'   => ['account.php', '◎']
];

// Only display Admin to administrators
if (!empty($admin)) {
    $navigation['Admin'] = ['admin.php', '◆'];
}

?>

<!-- Floating power button -->
<div class="dock-control">

    <button
        id="power"
        type="button"
        aria-label="Open navigation"
        aria-expanded="false"
        aria-controls="dock"
        title="Open navigation"
    >
        <svg
            viewBox="0 0 32 32"
            width="30"
            height="30"
            fill="none"
            stroke="currentColor"
            stroke-width="2.3"
            stroke-linecap="round"
        >
            <path d="M16 3V15M8 7A12 12 0 1 0 24 7"/>
        </svg>
    </button>

    <small id="power-label">MENU</small>

</div>

<!-- Navigation dock -->
<nav id="dock" hidden>

    <small>CAR / INTERFACE</small>

    <h2>Control Dock.</h2>

    <div class="dockgrid">

        <?php foreach ($navigation as $name => $item): ?>

            <a href="<?= e($item[0]) ?>">

                <span aria-hidden="true">
                    <?= e($item[1]) ?>
                </span>

                <?= e($name) ?>

            </a>

        <?php endforeach; ?>

    </div>

</nav>

</body>
</html>
