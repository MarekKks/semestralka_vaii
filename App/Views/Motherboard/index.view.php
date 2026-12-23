<?php

/** @var \App\Models\Motherboard[] $motherboards */
/** @var \Framework\Support\LinkGenerator $link */
?>

<h1>Procesory</h1>

<ul>
    <?php foreach ($motherboards as $motherobard): ?>
        <li><?= e($motherobard->getName()) ?></li>
    <?php endforeach; ?>
</ul>