/* Filtrovanie katalógu vytvorené s pomocou AI. */
document.addEventListener('DOMContentLoaded', function () {
    const tabulka = document.getElementById('tabulka-katalogu');
    if (!tabulka) {
        return;
    }

    const hladanie = document.getElementById('hladanie-katalogu');
    const kategoria = document.getElementById('kategoria-katalogu');
    const cena = document.getElementById('cena-katalogu');
    const vysledok = document.getElementById('pocet-komponentov');
    const reset = document.getElementById('vymazat-filtre');

    function filtrujKomponenty() {
        const hladanyNazov = hladanie.value.trim().toLowerCase();
        const vybranaKategoria = kategoria.value;
        const maxCena = cena.valueAsNumber;
        let pocetVysledkov = 0;

        for (const skupina of tabulka.tBodies) {
            let pocetVSkupine = 0;
            const spravnaKategoria = vybranaKategoria === '' || skupina.dataset.kategoria === vybranaKategoria;

            for (const riadok of skupina.querySelectorAll('tr[data-cena]')) {
                const nazov = riadok.cells[0].textContent.toLowerCase();
                const cenaKomponentu = Number(riadok.dataset.cena);
                const spravnyNazov = nazov.includes(hladanyNazov);
                const spravnaCena = Number.isNaN(maxCena) || cenaKomponentu <= maxCena;

                riadok.hidden = !(spravnaKategoria && spravnyNazov && spravnaCena);
                if (!riadok.hidden) {
                    pocetVSkupine++;
                }
            }

            skupina.hidden = pocetVSkupine === 0;
            pocetVysledkov += pocetVSkupine;
        }

        tabulka.hidden = pocetVysledkov === 0;
        if (pocetVysledkov === 0) {
            vysledok.textContent = 'Nenašli sa žiadne komponenty.';
        } else {
            vysledok.textContent = 'Počet zobrazených komponentov: ' + pocetVysledkov;
        }
    }

    function vymazFiltre() {
        hladanie.value = '';
        kategoria.value = '';
        cena.value = '';
        filtrujKomponenty();
        hladanie.focus();
    }

    hladanie.addEventListener('input', filtrujKomponenty);
    kategoria.addEventListener('change', filtrujKomponenty);
    cena.addEventListener('input', filtrujKomponenty);
    reset.addEventListener('click', vymazFiltre);
    filtrujKomponenty();
});
