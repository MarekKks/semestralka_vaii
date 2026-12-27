<?php

/** @var \App\Models\Motherboard $motherboard */
/** @var \App\Models\Socket[] $sockets */
/** @var \App\Models\Manufacturer[] $manufacturers */
/** @var \App\Models\MemoryType[] $memoryTypes */
/** @var Framework\Support\LinkGenerator $link */
?>



<form class="formular katalog obsah-karta" method="post" action="<?= $link->url('motherboard.save')?>">
    <input type="hidden" name="id" value="<?= $motherboard->getId()?>">
    <?php if (isset($error)): ?>
        <p class="chyba"><?= e($error) ?></p>
    <?php endif; ?>

    <label for="name">Názov maticnej dosky</label>
    <textarea required class="form-control" name="name" id="name"><?= e($motherboard->getName()) ?></textarea>
    <label for="price">Cena maticnej dosky</label>
    <textarea required class="form-control" name="price" id="price"><?= e($motherboard->getPrice()) ?></textarea>

    <label for="manufacturer_id">Výrobca maticnej dosky</label>
    <select name="manufacturer_id" id="manufacturer_id">
        <?php foreach ($manufacturers ?? [] as $manufacturer) { ?>
            <?php if ($motherboard->getManufacturerId() == $manufacturer->getId()) {?>
                <option value="<?= $manufacturer->getId()?>" selected><?= e($manufacturer->getName()) ?></option>
               
            <?php } else {?>
             <option value="<?= $manufacturer->getId()?>"><?= e($manufacturer->getName()) ?></option>
             <?php }?>
        <?php }?>
    </select>

    <label for="socket_id">Pätica maticnej dosky</label>
    <select name="socket_id" id="socket_id">
        <?php foreach ($sockets ?? [] as $socket) { ?>
            <?php if ($motherboard->getSocketId() == $socket->getId()) {?>
                <option value="<?= $socket->getId()?>" selected><?= e($socket->getName()) ?></option>
               
            <?php } else {?>
             <option value="<?= $socket->getId()?>"><?= e($socket->getName()) ?></option>
             <?php }?>
        <?php }?>
    </select>

    <label for="memory_type_id">Typ pamäte maticnej dosky</label>
    <select name="memory_type_id" id="memory_type_id">
        <?php foreach ($memoryTypes ?? [] as $memoryType) { ?>
            <?php if ($motherboard->getMemoryTypeId() == $memoryType->getId()) {?>
                <option value="<?= $memoryType->getId()?>" selected><?= e($memoryType->getName()) ?></option>
               
            <?php } else {?>
             <option value="<?= $memoryType->getId()?>"><?= e($memoryType->getName()) ?></option>
             <?php }?>
        <?php }?>
    </select>



    <button type="submit" class="tlacidlo">Uložiť</button>

</form>
