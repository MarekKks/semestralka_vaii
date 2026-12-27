<?php

/** @var \App\Models\Ram[] $rams */
/** @var \App\Models\Manufacturer[] $manufacturers */
/** @var \App\Models\MemoryType[] $memoryTypes */
/** @var \Framework\Support\LinkGenerator $link */

// Názvy z číselníkov si uložíme do polí podľa ID.
$manufacturerNames = [];
foreach ($manufacturers as $manufacturer) {
    $manufacturerNames[$manufacturer->getId()] = $manufacturer->getName();
}

$memoryTypeNames = [];
foreach ($memoryTypes as $memoryType) {
    $memoryTypeNames[$memoryType->getId()] = $memoryType->getName();
}
?>

<!-- Rozloženie tabuľky upravené s pomocou AI. -->
<main class="katalog">
    <div class="sprava-hlavicka">
        <h1>Pamäte RAM</h1>
        <?php if ($user->isLoggedIn() && $user->getRole() == 'admin') { ?>
            <a href="<?= $link->url('ram.add') ?>" class="tlacidlo">Pridať RAM</a>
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
                        <th scope="col">Typ pamäte</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rams as $ram): ?>
                        <tr>
                            <td><?= e($ram->getName()) ?></td>
                            <td class="cena"><?= number_format($ram->getPrice(), 2, ',', ' ') ?> €</td>
                            <td><?= e($manufacturerNames[$ram->getManufacturerId()] ?? '—') ?></td>
                            <td><?= e($memoryTypeNames[$ram->getMemoryTypeId()] ?? '—') ?></td>
                            <td>
                                <div class="tabulkove-akcie">
                                    <a href="<?= $link->url('ram.edit', ['id' => $ram->getId()]) ?>" class="tlacidlo">Upraviť</a>
                                    <form method="post" action="<?= $link->url('ram.delete') ?>">
                                        <input type="hidden" name="id" value="<?= $ram->getId() ?>">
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
