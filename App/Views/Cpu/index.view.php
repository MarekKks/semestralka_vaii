<?php

/** @var \App\Models\Cpu[] $cpus */
/** @var \Framework\Support\LinkGenerator $link */
?>

<h1>Procesory</h1>

<?php if ($user->isLoggedIn() && $user->getRole() == 'admin') { ?>
                <a href="<?= $link->url('cpu.add') ?>" class="btn btn-success">Pridať príspevok</a>
<?php } ?>


<ul>
    <?php if ($user->isLoggedIn() && $user->getRole() == 'admin') { ?>
        <?php foreach ($cpus as $cpu): ?>
            <li><?= 
                e($cpu->getName()) ?>
                <a href="<?= $link->url('cpu.edit', ['id' => $cpu->getId()]) ?>" class="tlacidlo">Upraviť</a>
            </li>
            <form method="post" action="<?= $link->url('cpu.delete') ?>">
                <input type="hidden" name="id" value="<?= $cpu->getId() ?>">
                <button type="submit" class="btn btn-danger">Zmazať</button>
            </form>
        <?php endforeach; ?>
    <?php }?>
</ul>