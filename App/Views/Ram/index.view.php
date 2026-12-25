<?php

/** @var \App\Models\Ram[] $rams */
/** @var \Framework\Support\LinkGenerator $link */
?>

<h1>Procesory</h1>

<?php if ($user->isLoggedIn() && $user->getRole() == 'admin') { ?>
            <a href="<?= $link->url('ram.add') ?>" class="btn btn-success">Pridať príspevok</a>
<?php } ?>


<ul>
    <?php if ($user->isLoggedIn() && $user->getRole() == 'admin') { ?>
        <?php foreach ($rams as $ram): ?>
            <li><?= 
                e($ram->getName()) ?>
                <a href="<?= $link->url('ram.edit', ['id' => $ram->getId()]) ?>" class="tlacidlo">Upraviť</a>
            </li>
            <form method="post" action="<?= $link->url('ram.delete') ?>">
                <input type="hidden" name="id" value="<?= $ram->getId() ?>">
                <button type="submit" class="btn btn-danger">Zmazať</button>
            </form>
        <?php endforeach; ?>
    <?php }?>
</ul>