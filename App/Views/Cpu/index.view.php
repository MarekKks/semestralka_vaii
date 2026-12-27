<?php

/** @var \App\Models\Cpu[] $cpus */
/** @var \App\Models\Manufacturer[] $manufacturers */
/** @var \App\Models\Socket[] $sockets */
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
?>

<!-- Rozloženie tabuľky upravené s pomocou AI. -->
<main class="katalog">
    <div class="sprava-hlavicka">
        <h1>Procesory</h1>
        <?php if ($user->isLoggedIn() && $user->getRole() == 'admin') { ?>
            <a href="<?= $link->url('cpu.add') ?>" class="tlacidlo">Pridať procesor</a>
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
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cpus as $cpu): ?>
                        <tr>
                            <td><?= e($cpu->getName()) ?></td>
                            <td class="cena"><?= number_format($cpu->getPrice(), 2, ',', ' ') ?> €</td>
                            <td><?= e($manufacturerNames[$cpu->getManufacturerId()] ?? '—') ?></td>
                            <td><?= e($socketNames[$cpu->getSocketId()] ?? '—') ?></td>
                            <td>
                                <div class="tabulkove-akcie">
                                    <a href="<?= $link->url('cpu.edit', ['id' => $cpu->getId()]) ?>" class="tlacidlo">Upraviť</a>
                                    <form method="post" action="<?= $link->url('cpu.delete') ?>">
                                        <input type="hidden" name="id" value="<?= $cpu->getId() ?>">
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
