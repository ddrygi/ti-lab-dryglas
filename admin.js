
const formularz = document.querySelector('#formularz-dodawania');
const listaUslug = document.querySelector('#lista-uslug');
const statusDodawania = document.querySelector('#status-dodawania');

formularz.addEventListener('submit', async function (event) {
    event.preventDefault();

    const nazwa = document.querySelector('#nazwa').value.trim();
    const cena = document.querySelector('#cena').value;

    statusDodawania.textContent = 'Dodawanie usługi...';

    try {
        const odpowiedz = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                nazwa: nazwa,
                cena: Number(cena)
            })
        });

        const dane = await odpowiedz.json();

        if (!odpowiedz.ok) {
            throw new Error(dane.blad || 'Nie udało się dodać usługi.');
        }

        // Tworzenie nowego wiersza tabeli
        const wiersz = document.createElement('tr');

        const komorkaNazwa = document.createElement('td');
        komorkaNazwa.textContent = dane.nazwa;

        const komorkaCena = document.createElement('td');
        komorkaCena.className = 'text-end';
        komorkaCena.textContent = dane.cena + ' zł';

        const komorkaAkcja = document.createElement('td');
        komorkaAkcja.className = 'text-end';

        // Formularz usuwania nowo dodanej usługi
        const formularzUsuwania = document.createElement('form');
        formularzUsuwania.method = 'post';
        formularzUsuwania.className = 'd-inline';

        const akcja = document.createElement('input');
        akcja.type = 'hidden';
        akcja.name = 'akcja';
        akcja.value = 'usun';

        const id = document.createElement('input');
        id.type = 'hidden';
        id.name = 'id';
        id.value = dane.id;

        const przyciskUsuwania = document.createElement('button');
        przyciskUsuwania.type = 'submit';
        przyciskUsuwania.className = 'btn btn-sm btn-outline-danger';
        przyciskUsuwania.textContent = 'Usuń';

        formularzUsuwania.append(akcja, id, przyciskUsuwania);
        komorkaAkcja.appendChild(formularzUsuwania);

        wiersz.append(
            komorkaNazwa,
            komorkaCena,
            komorkaAkcja
        );

        listaUslug.prepend(wiersz);

        formularz.reset();
        statusDodawania.textContent = 'Usługa została dodana.';

    } catch (blad) {
        statusDodawania.textContent = blad.message;
    }
});
