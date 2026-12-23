<?php

/** @var \App\Models\Cpu[] $cpus */
/** @var \Framework\Support\LinkGenerator $link */
?>

<h1>Procesory</h1>

<ul>
    <?php foreach ($cpus as $cpu): ?>
        <li><?= e($cpu->getName()) ?></li>
    <?php endforeach; ?>
</ul>