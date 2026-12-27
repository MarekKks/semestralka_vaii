<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Cpu[] $cpus */
/** @var \App\Models\Ram[] $rams */
/** @var \App\Models\Motherboard[] $motherboards */
?>

<!-- Rozloženie katalógu upravené s pomocou AI. -->
<main class="katalog katalog-domov">
    <h1>Katalóg komponentov</h1>

    <div class="obsah-karta tabulka-obal">
        <!-- Ovládanie filtrov doplnené s pomocou AI. -->
        <div class="formular">
            <div>
                <label for="hladanie-katalogu">Hľadať podľa názvu</label>
                <input type="search" id="hladanie-katalogu">
            </div>
            <div>
                <label for="kategoria-katalogu">Kategória</label>
                <select id="kategoria-katalogu">
                    <option value="">Všetky komponenty</option>
                    <option value="cpu">Procesory</option>
                    <option value="ram">Pamäte RAM</option>
                    <option value="dosky">Základné dosky</option>
                </select>
            </div>
            <div>
                <label for="cena-katalogu">Maximálna cena (€)</label>
                <input type="number" id="cena-katalogu" min="0" step="0.01">
            </div>
            <div>
                <button type="button" class="tlacidlo" id="vymazat-filtre">Vymazať filtre</button>
            </div>
        </div>
        <p id="pocet-komponentov" role="status"></p>

        <table class="tabulka" id="tabulka-katalogu">
            <thead>
                <tr>
                    <th scope="col">Komponent</th>
                    <th scope="col" class="cena">Cena</th>
                </tr>
            </thead>
            <tbody data-kategoria="cpu">
                <tr>
                    <th scope="rowgroup" colspan="2">Procesory</th>
                </tr>
                <?php foreach($cpus ?? [] as $cpu) { ?>
                    <tr data-cena="<?= $cpu->getPrice() ?>">
                        <td><?= e($cpu->getName())?></td>
                        <td class="cena"><?= number_format($cpu->getPrice(), 2, ',', ' ') ?> €</td>
                    </tr>
                <?php } ?>
            </tbody>
            <tbody data-kategoria="ram">
                <tr>
                    <th scope="rowgroup" colspan="2">Pamäte RAM</th>
                </tr>
                <?php foreach($rams ?? [] as $ram) { ?>
                    <tr data-cena="<?= $ram->getPrice() ?>">
                        <td><?= e($ram->getName())?></td>
                        <td class="cena"><?= number_format($ram->getPrice(), 2, ',', ' ') ?> €</td>
                    </tr>
                <?php } ?>
            </tbody>
            <tbody data-kategoria="dosky">
                <tr>
                    <th scope="rowgroup" colspan="2">Základné dosky</th>
                </tr>
                <?php foreach($motherboards ?? [] as $motheboard) { ?>
                    <tr data-cena="<?= $motheboard->getPrice() ?>">
                        <td><?= e($motheboard->getName())?></td>
                        <td class="cena"><?= number_format($motheboard->getPrice(), 2, ',', ' ') ?> €</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>
