<?php

/** @var \App\Models\Motherboard[] $motherboards */
/** @var \App\Models\Manufacturer[] $manufacturers */
/** @var \App\Models\Socket[] $sockets */
/** @var \App\Models\MemoryType[] $memoryTypes */
/** @var \Framework\Support\LinkGenerator $link */

// Názvy z číselníkov si uložíme do polí podľa ID.
$manufacturerNames = [];
foreach ($manufacturers as $manufacturer) {
    $manufacturerNames[$manufacturer->getId()] = $manufacturer->getName();
}

$socketNames = [];
foreach ($sockets as $socket) {
    $socketNames[$socket->getId()] = $socket->getName();
}

$memoryTypeNames = [];
foreach ($memoryTypes as $memoryType) {
    $memoryTypeNames[$memoryType->getId()] = $memoryType->getName();
}
?>

<!-- Rozloženie tabuľky upravené s pomocou AI. -->
<main class="katalog">
    <div class="sprava-hlavicka">
        <h1>Základné dosky</h1>
        <?php if ($user->isLoggedIn() && $user->getRole() == 'admin') { ?>
            <a href="<?= $link->url('motherboard.add') ?>" class="tlacidlo">Pridať dosku</a>
        <?php } ?>
    </div>

    <?php if ($user->isLoggedIn() && $user->getRole() == 'admin') { ?>
        <div class="obsah-karta tabulka-obal">
            <table class="tabulka tabulka-spravy">
                <thead>
                    <tr>
                        <th scope="col">Názov</th>
                        <th scope="col">Cena</th>
                        <th scope="col">Výrobca</th>
                        <th scope="col">Pätica</th>
                        <th scope="col">Typ pamäte</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($motherboards as $motherboard): ?>
                        <tr>
                            <td><?= e($motherboard->getName()) ?></td>
                            <td class="cena"><?= number_format($motherboard->getPrice(), 2, ',', ' ') ?> €</td>
                            <td><?= e($manufacturerNames[$motherboard->getManufacturerId()] ?? '—') ?></td>
                            <td><?= e($socketNames[$motherboard->getSocketId()] ?? '—') ?></td>
                            <td><?= e($memoryTypeNames[$motherboard->getMemoryTypeId()] ?? '—') ?></td>
                            <td>
                                <div class="tabulkove-akcie">
                                    <a href="<?= $link->url('motherboard.edit', ['id' => $motherboard->getId()]) ?>" class="tlacidlo">Upraviť</a>
                                    <form method="post" action="<?= $link->url('motherboard.delete') ?>">
                                        <input type="hidden" name="id" value="<?= $motherboard->getId() ?>">
                                        <button type="submit" class="tlacidlo zmazat">Zmazať</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php }?>
</main>
