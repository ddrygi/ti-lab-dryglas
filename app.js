const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

przycisk.addEventListener('click', function () {
    const otwarte = menu.classList.toggle('menu--open');
    przycisk.setAttribute('aria-expanded', otwarte);
});

const statusInfo = document.querySelector('#status');
const tabelaBody = document.querySelector('#cennik-tabela tbody');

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

async function wczytajUslugi() {
    try {
        if (statusInfo) {
            statusInfo.textContent = 'Wczytywanie cennika...';
        }

        const odpowiedz = await fetch('api.php');
        if (!odpowiedz.ok) {
            throw new Error('HTTP ' + odpowiedz.status);
        }

        const uslugi = await odpowiedz.json();
        pokazTabele(uslugi);

        if (statusInfo) {
            statusInfo.textContent = '';
        }
    } catch (blad) {
        if (statusInfo) {
            statusInfo.textContent = 'Nie udało się wczytać cennika.';
        }
    }
}

wczytajUslugi();