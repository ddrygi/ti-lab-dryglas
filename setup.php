<?php
require 'baza.php';

$pdo->exec('CREATE TABLE IF NOT EXISTS uslugi (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nazwa TEXT NOT NULL,
    cena INTEGER NOT NULL,
    popularnosc INTEGER NOT NULL DEFAULT 10
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS uzytkownicy (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    login TEXT NOT NULL UNIQUE,
    haslo_hash TEXT NOT NULL
)');

$ileUslug = (int) $pdo->query('SELECT COUNT(*) FROM uslugi')->fetchColumn();
if ($ileUslug === 0) {
    $dodajUsluge = $pdo->prepare('INSERT INTO uslugi (nazwa, cena, popularnosc) VALUES (:nazwa, :cena, :popularnosc)');
    $uslugiStartowe = [
        ['nazwa' => 'Przegląd podstawowy', 'cena' => 120, 'popularnosc' => 45],
        ['nazwa' => 'Wymiana dętki / opony', 'cena' => 40, 'popularnosc' => 30],
        ['nazwa' => 'Kompleksowy serwis', 'cena' => 250, 'popularnosc' => 10],
        ['nazwa' => 'Regulacja przerzutek / hamulców', 'cena' => 50, 'popularnosc' => 15],
    ];
    foreach ($uslugiStartowe as $u) {
        $dodajUsluge->execute([
            'nazwa' => $u['nazwa'],
            'cena' => $u['cena'],
            'popularnosc' => $u['popularnosc'],
        ]);
    }
}

$ileUserow = (int) $pdo->query('SELECT COUNT(*) FROM uzytkownicy')->fetchColumn();
if ($ileUserow === 0) {
    $hasloHash = password_hash('Szprycha!2026', PASSWORD_DEFAULT);
    $dodajAdmina = $pdo->prepare('INSERT INTO uzytkownicy (login, haslo_hash) VALUES (:login, :hash)');
    $dodajAdmina->execute([
        'login' => 'admin',
        'hash' => $hasloHash,
    ]);
}

echo "Baza gotowa.\n";