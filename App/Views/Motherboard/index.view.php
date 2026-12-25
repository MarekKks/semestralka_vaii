<?php

/** @var \App\Models\Motherboard[] $motherboards */
/** @var \Framework\Support\LinkGenerator $link */
?>

<h1>Procesory</h1>

<?php if ($user->isLoggedIn() && $user->getRole() == 'admin') { ?>
            <a href="<?= $link->url('motherboard.add') ?>" class="btn btn-success">Pridať príspevok</a>
<?php } ?>


<ul>
    <?php if ($user->isLoggedIn() && $user->getRole() == 'admin') { ?>
        <?php foreach ($motherboards as $motherboard): ?>
            <li><?= 
                e($motherboard->getName()) ?>
                <a href="<?= $link->url('motherboard.edit', ['id' => $motherboard->getId()]) ?>" class="tlacidlo">Upraviť</a>
            </li>
            <form method="post" action="<?= $link->url('motherboard.delete') ?>">
                <input type="hidden" name="id" value="<?= $motherboard->getId() ?>">
                <button type="submit" class="btn btn-danger">Zmazať</button>
            </form>
        <?php endforeach; ?>
    <?php }?>
</ul>