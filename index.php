<!DOCTYPE html>
<?php
require 'baza.php';

$firma = 'Szprycha';
$rok = date('Y');
$cennik = $pdo->query('SELECT nazwa, cena FROM uslugi ORDER BY id')->fetchAll();

?>
<html lang="pl">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Szprycha - serwis rowerowy</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
  <header class="site-header">
    <a class="logo" href="#">
        <svg viewBox="0 0 120 64" width="72" height="38" role="img" aria-labelledby="logo-tytul">
            <title id="logo-tytul">Szprycha</title>
            <circle cx="28" cy="42" r="18" fill="none" stroke="#4426FF" stroke-width="5"/>
            <circle cx="92" cy="42" r="18" fill="none" stroke="#4426FF" stroke-width="5"/>
            <polyline points="28,42 48,14 80,14 92,42" fill="none" stroke="#000" stroke-width="5" stroke-linejoin="round"/>
            <polyline points="48,14 60,42 80,14" fill="none" stroke="#000" stroke-width="5" stroke-linejoin="round"/>
        </svg>
        <span>Szprycha</span>
    </a>

    <button class="menu-toggle" aria-expanded="false" aria-controls="menu">Menu</button>

    <nav class="menu" id="menu">
        <a href="#uslugi">Usługi</a>
        <a href="#cennik">Cennik</a>
        <a href="#kontakt">Kontakt</a>
    </nav>
</header>

    <main>
        <section id="uslugi">
            <h2>Nasze usługi</h2>
            <div class="cards">
                <article class="card">
                    <h3>Przegląd</h3>
                    <p>Hamulce i przerzutki.</p>
                    <p class="card_price">od 120 zł</p>
                </article>
                <article class="card">
                    <h3>Wymiana opony</h3>
                    <p>Szybka wymiana dętki lub opony.</p>
                    <p class="card_price">od 40 zł</p>
                </article>
                <article class="card card--highlight">
                    <h3>Kompleksowy serwis</h3>
                    <p>Pełne smarowanie, regulacja i czyszczenie.</p>
                    <p class="card_price">od 250 zł</p>
                    <p><strong>Najczęściej wybierane</strong></p>
                </article>
            </div>
        </section>
        
        <section id="cennik">
            <h2>Cennik szczegółowy</h2>
            <p>
                <label for="max">Maksymalna cena (zł): </label>
                <input type="number" id="max" min="0" placeholder="np. 100">
            </p>
            <p id="status" role="status"></p>
            <table class="price-table" id="cennik-tabela">
                <thead>
                    <tr>
                        <th>Usługa</th>
                        <th class="num">Cena</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cennik as $usluga): ?>
                        <tr>
                            <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
                            <td class="num"><?= $usluga['cena'] ?> zł</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h3>Popularność usług</h3>
            <svg id="wykres" width="460" height="220" role="img" aria-label="Wykres popularności usług"></svg>
        </section>
    </main>

   <footer id="kontakt">
    <h2>Kontakt</h2>
    <p>Pracownia Rowerowa Szprycha, Bydgoszcz</p>
    <p>Telefon: <a href="tel:+48500100200">500 100 200</a></p>
    <p>E-mail: <a href="mailto:kontakt@szprycha-serwis.pl">kontakt@szprycha-serwis.pl</a></p>
    <p>&copy; <?= $rok ?> <?= $firma ?></p>
</footer>
</body>
</html>
