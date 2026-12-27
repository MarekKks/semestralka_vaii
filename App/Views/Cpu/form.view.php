<?php

/** @var \App\Models\Cpu $cpu */
/** @var \App\Models\Socket[] $sockets */
/** @var \App\Models\Manufacturer[] $manufacturers */
/** @var Framework\Support\LinkGenerator $link */
?>



<form class="formular katalog obsah-karta" method="post" action="<?= $link->url('cpu.save')?>">
    <?php if (isset($error)): ?>
        <p class="chyba"><?= e($error) ?></p>
    <?php endif; ?>
    <input type="hidden" name="id" value="<?= $cpu->getId()?>">

    <label for="name">Názov CPU</label>
    <textarea required class="form-control" name="name" id="name"><?= e($cpu->getName()) ?></textarea>
    <label for="price">Cena CPU</label>
    <textarea required class="form-control" name="price" id="price"><?= e($cpu->getPrice()) ?></textarea>

    <label for="manufacturer_id">Výrobca CPU</label>
    <select name="manufacturer_id" id="manufacturer_id">
        <?php foreach ($manufacturers ?? [] as $manufacturer) { ?>
            <?php if ($cpu->getManufacturerId() == $manufacturer->getId()) {?>
                <option value="<?= $manufacturer->getId()?>" selected><?= e($manufacturer->getName()) ?></option>
               
            <?php } else {?>
             <option value="<?= $manufacturer->getId()?>"><?= e($manufacturer->getName()) ?></option>
             <?php }?>
        <?php }?>
    </select>

    <label for="socket_id">Pätica CPU</label>
    <select name="socket_id" id="socket_id">
        <?php foreach ($sockets ?? [] as $socket) { ?>
            <?php if ($cpu->getSocketId() == $socket->getId()) {?>
                <option value="<?= $socket->getId()?>" selected><?= e($socket->getName()) ?></option>
               
            <?php } else {?>
             <option value="<?= $socket->getId()?>"><?= e($socket->getName()) ?></option>
             <?php }?>
        <?php }?>
    </select>

    <button type="submit" class="tlacidlo">Uložiť</button>

</form>
