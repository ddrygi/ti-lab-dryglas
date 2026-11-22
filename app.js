const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

przycisk.addEventListener('click', function () {
    const otwarte = menu.classList.toggle('menu--open');
    przycisk.setAttribute('aria-expanded', otwarte);
});

const statusInfo = document.querySelector('#status');
const tabelaBody = document.querySelector('#cennik-tabela tbody');
const poleMax = document.querySelector('#max');
const wykres = document.querySelector('#wykres');

function pokazTabele(uslugi) {
    if (!tabelaBody) return;
    tabelaBody.textContent = '';

    uslugi.forEach(function (usluga) {
        const wiersz = document.createElement('tr');

        const komorkaNazwa = document.createElement('td');
        komorkaNazwa.textContent = usluga.nazwa;

        const komorkaCena = document.createElement('td');
        komorkaCena.textContent = usluga.cena + ' zł';

        wiersz.append(komorkaNazwa, komorkaCena);
        tabelaBody.append(wiersz);
    });
}

function rysujWykres(uslugi) {
    if (!wykres) return;
    const SVG_NS = 'http://www.w3.org/2000/svg';
    wykres.textContent = '';
    wykres.setAttribute('height', Math.max(40, uslugi.length * 40));

    const najwieksza = Math.max(1, ...uslugi.map(function (u) {
        return Number(u.popularnosc) || 0;
    }));

    uslugi.forEach(function (usluga, i) {
        const y = i * 40;

        const etykieta = document.createElementNS(SVG_NS, 'text');
        etykieta.setAttribute('x', 0);
        etykieta.setAttribute('y', y + 20);
        etykieta.textContent = usluga.nazwa;

        const dlugosc = (Number(usluga.popularnosc) || 0) / najwieksza * 220;
        const pasek = document.createElementNS(SVG_NS, 'rect');
        pasek.setAttribute('x', 190);
        pasek.setAttribute('y', y + 4);
        pasek.setAttribute('width', dlugosc);
        pasek.setAttribute('height', 24);
        pasek.setAttribute('fill', '#4426FF');

        const wartosc = document.createElementNS(SVG_NS, 'text');
        wartosc.setAttribute('x', 196 + dlugosc);
        wartosc.setAttribute('y', y + 20);
        wartosc.textContent = usluga.popularnosc;

        wykres.append(etykieta, pasek, wartosc);
    });
}

async function wczytajUslugi(max = '') {
    try {
        if (statusInfo) {
            statusInfo.textContent = 'Wczytywanie cennika...';
        }

        const adres = max === ''
            ? 'api.php'
            : 'api.php?max=' + encodeURIComponent(max);

        const odpowiedz = await fetch(adres);
        if (!odpowiedz.ok) {
            throw new Error('HTTP ' + odpowiedz.status);
        }

        const uslugi = await odpowiedz.json();
        pokazTabele(uslugi);
        rysujWykres(uslugi);

        if (statusInfo) {
            statusInfo.textContent = '';
        }
    } catch (blad) {
        if (statusInfo) {
            statusInfo.textContent = 'Nie udało się wczytać cennika.';
        }
    }
}

let opoznienie;
if (poleMax) {
    poleMax.addEventListener('input', function () {
        clearTimeout(opoznienie);
        opoznienie = setTimeout(function () {
            wczytajUslugi(poleMax.value.trim());
        }, 300);
    });
}

wczytajUslugi();
