<?php

/** @var \App\Models\Komponent[] $komponenty */
/** @var array $kategorie */
/** @var Framework\Support\LinkGenerator $link */
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <a href="<?= $link->url('komponent.add') ?>" class="btn btn-success">Pridať komponent</a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label for="filter-hladat" class="form-label">Hľadať v názve</label>
                    <input type="text" id="filter-hladat" class="form-control" placeholder="napr. Ryzen">
                </div>
                <div class="col-6 col-md-2">
                    <label for="filter-kategoria" class="form-label">Kategória</label>
                    <select id="filter-kategoria" class="form-select">
                        <option value="">Všetky</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="filter-patica" class="form-label">Patica</label>
                    <select id="filter-patica" class="form-select">
                        <option value="">Všetky</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="filter-pamat" class="form-label">Typ pamäte</label>
                    <select id="filter-pamat" class="form-select">
                        <option value="">Všetky</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="filter-triedenie" class="form-label">Triedenie</label>
                    <select id="filter-triedenie" class="form-select">
                        <option value="id">Pôvodné</option>
                        <option value="nazov">Názov A–Z</option>
                        <option value="cena-asc">Cena vzostupne</option>
                        <option value="cena-desc">Cena zostupne</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="filter-cena-od" class="form-label">Cena od (€)</label>
                    <input type="number" min="0" step="0.01" id="filter-cena-od" class="form-control">
                </div>
                <div class="col-6 col-md-2">
                    <label for="filter-cena-do" class="form-label">Cena do (€)</label>
                    <input type="number" min="0" step="0.01" id="filter-cena-do" class="form-control">
                </div>
                <div class="col-12 col-md-8 d-flex align-items-end justify-content-between">
                    <span id="pocet-vysledkov" class="text-muted"></span>
                    <button type="button" id="filter-reset" class="btn btn-outline-secondary">Resetovať</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card obsah-karta shadow-sm">
        <div class="table-responsive">
            <table id="komponenty-tabulka" class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Názov</th>
                    <th>Kategória</th>
                    <th>Cena</th>
                    <th>Patica</th>
                    <th>Typ pamäte</th>
                    <th class="text-end">Akcie</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($komponenty as $k) { ?>
                    <?php $nazovKategorie = $kategorie[$k->getKategoriaId()] ?? ''; ?>
                    <tr data-id="<?= $k->getId() ?>"
                        data-nazov="<?= e($k->getNazov()) ?>"
                        data-kategoria="<?= e($nazovKategorie) ?>"
                        data-cena="<?= $k->getCena() ?>"
                        data-patica="<?= e($k->getPatica() ?? '') ?>"
                        data-pamat="<?= e($k->getTypPamate() ?? '') ?>">
                        <td><?= $k->getId() ?></td>
                        <td><strong><?= e($k->getNazov()) ?></strong></td>
                        <td><?= e($nazovKategorie ?: '-') ?></td>
                        <td><?= number_format($k->getCena(), 2, ',', ' ') ?> €</td>
                        <td><?= e($k->getPatica() ?: '-') ?></td>
                        <td><?= e($k->getTypPamate() ?: '-') ?></td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="<?= $link->url('komponent.edit', ['id' => $k->getId()]) ?>"
                                   class="btn btn-sm btn-primary">Upraviť</a>
                                <form method="post" action="<?= $link->url('komponent.delete') ?>">
                                    <input type="hidden" name="id" value="<?= $k->getId() ?>">
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Naozaj vymazať?')">Zmazať</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                <tr id="ziadne-vysledky" hidden>
                    <td colspan="7" class="text-center text-muted py-4">
                        Žiadny komponent nevyhovuje filtrom.
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="<?= $link->asset('js/komponenty.js') ?>"></script>