<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Cpu[] $cpus */
/** @var \App\Models\Ram[] $rams */
/** @var \App\Models\Motherboard[] $motherboards */
?>

<main class="container flex-grow-1 py-5 d-flex align-items-center justify-content-center">
    <section class="obsah-placeholder obsah-karta text-center w-100">
        <h1 class="h2 mb-3">Obsah stránky</h1>
        <?php foreach($cpus ?? [] as $cpu) { ?>
            <p class="text-muted mb-0"><?= $cpu->getName()?></p>
        <?php } ?>
        <?php foreach($rams ?? [] as $ram) { ?>
            <p class="text-muted mb-0"><?= $ram->getName()?></p>
        <?php } ?>
        <?php foreach($motherboards ?? [] as $motheboard) { ?>
            <p class="text-muted mb-0"><?= $motheboard->getName()?></p>
        <?php } ?>
    </section>
</main>
