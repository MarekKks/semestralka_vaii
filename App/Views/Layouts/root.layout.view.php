<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <title><?= App\Configuration::APP_NAME ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
            crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= $link->asset('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
    <script src="<?= $link->asset('js/script.js') ?>"></script>
</head>
<body class="d-flex flex-column min-vh-100">

<header class="container-fluid d-flex justify-content-between align-items-center hlavna-navigacia">
    <div class="d-flex align-items-center gap-3 gap-md-4 navigacia-obalka">
        <a class="navigacia-link logo" href="<?= $link->url("home.index") ?>"> PCBuilder</a>
        <nav class="d-flex gap-2 navigacia">
            <a class="navigacia-link " href="<?= $link->url("home.index") ?>">Katalóg</a>
            <?php if ($user->isLoggedIn()) { ?>
            <a class="navigacia-link" href="<?= $link->url('compatibility.index') ?>">Kontrola kompatibility</a>
                <?php if ($user->getRole() === 'admin') { ?>
                    <a class="navigacia-link" href="<?= $link->url('cpu.index')?>">Sprava procesorov</a>
                    <a class="navigacia-link" href="<?= $link->url('motherboard.index')?>">Sprava maticnych dosiek</a>
                    <a class="navigacia-link" href="<?= $link->url('ram.index')?>">Sprava RAM</a>
                <?php } ?>
            <?php } ?>
        </nav>
    </div>
    <div class="d-flex align-items-center gap-3 uzivatel">
        <?php if ($user->isLoggedIn()) { ?>
            <span class="meno"><?= e($user->getName()) ?></span>
            <a href="<?= $link->url('auth.logout') ?>" class="navigacia-link odhlasit">Odhlásiť</a>
        <?php } else { ?>
            <a href="<?= $link->url('auth.login') ?>" class="navigacia-link prihlasit">Prihlásiť</a>
            <a href="<?= $link->url('auth.register') ?>" class="navigacia-link registrovat">Registrovať</a>
        <?php } ?>
    </div>
</header>

<?= $contentHTML ?>

<footer class="hlavna-paticka text-center py-3 mt-auto">
    <div class="container">
        <p class="mb-0">&copy; 2026 PCBuilder – Semestrálna aplikácia VAII</p>
    </div>
</footer>
</body>
</html>
