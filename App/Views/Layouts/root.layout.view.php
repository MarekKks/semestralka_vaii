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
<body>

<header class="hlavna-navigacia" >
    <div class="navigacia-obalka">
        <a class="navigacia-link logo" href="<?= $link->url("home.index") ?>"> PCBuilder</a>
        <nav class="navigacia">
            <a class="navigacia-link" href="<?= $link->url("home.index") ?>">Katalóg</a>
            <?php if ($user->isLoggedIn()) { ?>
            <a class="navigacia-link" href="<?= $link->url('compatibility.index') ?>">Kontrola kompatibility</>
                <?php if ($user->getRole() === 'admin') { ?>
                    <a class="navigacia-link" href="<?= $link->url('cpu.index')?>">Sprava procesorov</a>
                    <a class="navigacia-link" href="<?= $link->url('motherboard.index')?>">Sprava maticnych dosiek</a>
                    <a class="navigacia-link" href="<?= $link->url('ram.index')?>">Sprava RAM</a>
                <?php } ?>
            <?php } ?>
        </nav>
    </div>
    <div class="uzivatel">
        <?php if ($user->isLoggedIn()) { ?>
            <span ><?= e($user->getName()) ?></span>
            <a class="navigacia-link odhlasit" href="<?= $link->url('auth.logout') ?>" >Odhlásiť</a>
        <?php } else { ?>
            <a class="navigacia-link" href="<?= $link->url('auth.login') ?>" >Prihlásiť</a>
            <a class="navigacia-link" href="<?= $link->url('auth.register') ?>">Registrovať</a>
        <?php } ?>
    </div>
</header>

<?= $contentHTML ?>

<footer class="hlavna-paticka">
    <div>
        <p class="mb-0">&copy; 2026 PCBuilder – Semestrálna aplikácia VAII</p>
    </div>
</footer>
</body>
</html>
