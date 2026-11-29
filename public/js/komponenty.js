/**
 * Jeden riadok tabuľky komponentov + logika, či vyhovuje filtrom.
 */
class KomponentRow {
    constructor(element) {
        const d = element.dataset;
        this.element = element;
        this.id = parseInt(d.id, 10);
        this.nazov = (d.nazov || '').toLowerCase();
        this.kategoria = d.kategoria || '';
        this.patica = d.patica || '';
        this.pamat = d.pamat || '';
        this.cena = parseFloat(d.cena) || 0;
    }

    matches(f) {
        if (f.hladat && !this.nazov.includes(f.hladat)) return false;
        if (f.kategoria && this.kategoria !== f.kategoria) return false;
        if (f.patica && this.patica !== f.patica) return false;
        if (f.pamat && this.pamat !== f.pamat) return false;
        if (f.cenaOd !== null && this.cena < f.cenaOd) return false;
        if (f.cenaDo !== null && this.cena > f.cenaDo) return false;
        return true;
    }
}

/**
 * Filtrovanie a triedenie tabuľky komponentov na strane klienta.
 */
class KomponentFilter {
    constructor(root) {
        this.root = root;
        this.tbody = root.querySelector('tbody');
        this.rows = [...this.tbody.querySelectorAll('tr[data-id]')].map(r => new KomponentRow(r));
        this.emptyRow = root.querySelector('#ziadne-vysledky');
        this.counter = document.getElementById('pocet-vysledkov');
        this.inputs = {
            hladat: document.getElementById('filter-hladat'),
            kategoria: document.getElementById('filter-kategoria'),
            patica: document.getElementById('filter-patica'),
            pamat: document.getElementById('filter-pamat'),
            cenaOd: document.getElementById('filter-cena-od'),
            cenaDo: document.getElementById('filter-cena-do'),
            triedenie: document.getElementById('filter-triedenie'),
        };
        this.fillSelects();
        this.bindEvents();
        this.apply();
    }

    fillSelects() {
        for (const pole of ['kategoria', 'patica', 'pamat']) {
            const hodnoty = [...new Set(this.rows.map(r => r[pole]).filter(Boolean))].sort();
            for (const h of hodnoty) {
                this.inputs[pole].add(new Option(h, h));
            }
        }
    }

    bindEvents() {
        const oneskorene = debounce(() => this.apply(), 200);
        this.inputs.hladat.addEventListener('input', oneskorene);
        this.inputs.cenaOd.addEventListener('input', oneskorene);
        this.inputs.cenaDo.addEventListener('input', oneskorene);
        for (const nazov of ['kategoria', 'patica', 'pamat', 'triedenie']) {
            this.inputs[nazov].addEventListener('change', () => this.apply());
        }
        document.getElementById('filter-reset').addEventListener('click', () => this.reset());
    }

    readFilters() {
        const cislo = el => (el.value === '' ? null : parseFloat(el.value));
        return {
            hladat: this.inputs.hladat.value.trim().toLowerCase(),
            kategoria: this.inputs.kategoria.value,
            patica: this.inputs.patica.value,
            pamat: this.inputs.pamat.value,
            cenaOd: cislo(this.inputs.cenaOd),
            cenaDo: cislo(this.inputs.cenaDo),
        };
    }

    sortRows(rows) {
        const sortFns = {
            id: (a, b) => a.id - b.id,
            nazov: (a, b) => a.nazov.localeCompare(b.nazov, 'sk'),
            'cena-asc': (a, b) => a.cena - b.cena,
            'cena-desc': (a, b) => b.cena - a.cena,
        };
        return [...rows].sort(sortFns[this.inputs.triedenie.value] || sortFns.id);
    }

    apply() {
        const filtre = this.readFilters();
        let zobrazene = 0;
        for (const row of this.sortRows(this.rows)) {
            const vyhovuje = row.matches(filtre);
            row.element.hidden = !vyhovuje;
            this.tbody.insertBefore(row.element, this.emptyRow);
            if (vyhovuje) zobrazene++;
        }
        this.emptyRow.hidden = zobrazene > 0;
        this.counter.textContent = `Zobrazených ${zobrazene} z ${this.rows.length}`;
    }

    reset() {
        for (const input of Object.values(this.inputs)) {
            input.value = input.tagName === 'SELECT' ? input.options[0].value : '';
        }
        this.apply();
    }
}

function debounce(fn, ms) {
    let casovac;
    return (...args) => {
        clearTimeout(casovac);
        casovac = setTimeout(() => fn(...args), ms);
    };
}

document.addEventListener('DOMContentLoaded', () => {
    const tabulka = document.getElementById('komponenty-tabulka');
    if (tabulka) {
        new KomponentFilter(tabulka);
    }
});