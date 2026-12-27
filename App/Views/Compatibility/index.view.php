<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Cpu[] $cpus */
/** @var \App\Models\Ram[] $rams */
/** @var \App\Models\Motherboard[] $motherboards */
?>

<main class="container flex-grow-1 py-4 kompatibilita obsah-karta">
    <div class="obsah-kompatibility">

        <div class="err chyba">
            <?php if(isset($error) != null) {
                e($error);
            }?>
        </div>

        <form class="formular" method="post" action="<?= $link->url('compatibility.check')?>">
            <section>
                <label for="cpu_id">Procesor</label>
                <select name="cpu_id" id="cpu_id">
                    <?php foreach ($cpus ?? [] as $cpuOpt) { ?>
                        <?php if (isset($cpu)) { ?>
                            <?php if ($cpu->getId() === $cpuOpt->getId()) { ?>
                                <option value="<?= $cpuOpt->getId() ?>" selected><?= e($cpuOpt->getName()) ?></option>
                            <?php } else { ?>
                                <option value="<?= $cpuOpt->getId() ?>"><?= e($cpuOpt->getName()) ?></option>
                            <?php } ?>
                        <?php } else { ?>
                            <option value="<?= $cpuOpt->getId() ?>"><?= e($cpuOpt->getName()) ?></option>
                        <?php } ?>
                    <?php } ?>
                </select>
            </section>

            <section>
                <label for="ram_id">Operačná pamäť</label>
                <select name="ram_id" id="ram_id">
                    <?php foreach ($rams ?? [] as $ramOpt) { ?>
                        <?php if (isset($ram)) { ?>
                            <?php if ($ram->getId() === $ramOpt->getId()) { ?>
                                <option value="<?= $ramOpt->getId() ?>" selected><?= e($ramOpt->getName()) ?></option>
                            <?php } else { ?>
                                <option value="<?= $ramOpt->getId() ?>"><?= e($ramOpt->getName()) ?></option>
                            <?php } ?>
                        <?php } else { ?>
                            <option value="<?= $ramOpt->getId() ?>"><?= e($ramOpt->getName()) ?></option>
                        <?php } ?>
                    <?php } ?>
                </select>
            </section>

            <section>
                <label for="motherboard_id">Základná doska</label>
                <select name="motherboard_id" id="motherboard_id">
                    <?php foreach ($motherboards ?? [] as $motherboardOpt) { ?>
                        <?php if (isset($motherboard)) { ?>
                            <?php if ($motherboard->getId() === $motherboardOpt->getId()) { ?>
                                <option value="<?= $motherboardOpt->getId() ?>" selected><?= e($motherboardOpt->getName()) ?></option>
                            <?php } else { ?>
                                <option value="<?= $motherboardOpt->getId() ?>"><?= e($motherboardOpt->getName()) ?></option>
                            <?php } ?>
                        <?php } else { ?>
                            <option value="<?= $motherboardOpt->getId() ?>"><?= e($motherboardOpt->getName()) ?></option>
                        <?php } ?>
                    <?php } ?>
                </select>
            </section>
            <button type="submit" class="tlacidlo">Skontrolovať</button>
        </form>

        <div class="vysledky">            
            <?php if(isset($cpuCompatible) != null) { ?>
                <section class="polozka">
                    <?php if ($cpuCompatible) {?>
                        <p class="stav ok"><?= e('Maticna doska s CPU su kompatibilne') ?></p>
                    <?php } else {?>
                        <p class="stav chyba"><?= e('Maticna doska s CPU nie su kompatibilne') ?></p>
                    <?php }?>
                </section>
            <?php }?>

            <?php if(isset($ramCompatible) != null) { ?>
                <section class="polozka">
                    <?php if ($ramCompatible) {?>
                        <p class="stav ok"><?= e('Maticna doska s RAM su kompatibilne') ?></p>
                    <?php } else {?>
                        <p class="stav chyba"><?= e('Maticna doska s RAM nie su kompatibilne') ?></p>
                    <?php }?>
                </section>
            <?php }?>
        </div>


    </div>
</main>
