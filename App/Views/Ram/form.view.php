<?php

/** @var \App\Models\Ram $ram */
/** @var \App\Models\Socket[] $sockets */
/** @var \App\Models\Manufacturer[] $manufacturers */
/** @var \App\Models\MemoryType[] $memoryTypes */
/** @var Framework\Support\LinkGenerator $link */
?>



<form class="formular katalog obsah-karta" method="post" action="<?= $link->url('ram.save')?>">
    <input type="hidden" name="id" value="<?= $ram->getId()?>">

    <?php if (isset($error)): ?>
        <p class="chyba"><?= e($error) ?></p>
    <?php endif; ?>

    <label for="name">Názov RAM</label>
    <textarea required class="form-control" name="name" id="name"><?= e($ram->getName()) ?></textarea>
    <label for="price">Cena RAM</label>
    <textarea required class="form-control" name="price" id="price"><?= e($ram->getPrice()) ?></textarea>

    <label for="manufacturer_id">Výrobca RAM</label>
    <select name="manufacturer_id" id="manufacturer_id">
        <?php foreach ($manufacturers ?? [] as $manufacturer) { ?>
            <?php if ($ram->getManufacturerId() == $manufacturer->getId()) {?>
                <option value="<?= $manufacturer->getId()?>" selected><?= e($manufacturer->getName()) ?></option>
               
            <?php } else {?>
             <option value="<?= $manufacturer->getId()?>"><?= e($manufacturer->getName()) ?></option>
             <?php }?>
        <?php }?>
    </select>

    <label for="memory_type_id">Typ pamäte RAM</label>
    <select name="memory_type_id" id="memory_type_id">
        <?php foreach ($memoryTypes ?? [] as $memoryType) { ?>
            <?php if ($ram->getMemoryTypeId() == $memoryType->getId()) {?>
                <option value="<?= $memoryType->getId()?>" selected><?= e($memoryType->getName()) ?></option>
               
            <?php } else {?>
             <option value="<?= $memoryType->getId()?>"><?= e($memoryType->getName()) ?></option>
             <?php }?>
        <?php }?>
    </select>

    <button type="submit" class="tlacidlo">Uložiť</button>

</form>
