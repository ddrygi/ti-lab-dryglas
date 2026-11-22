<?php
require 'baza.php';

header('Content-Type: application/json; charset=utf-8');

function odpowiedz(int $kod, array $dane): void
{
    http_response_code($kod);
    echo json_encode($dane, JSON_UNESCAPED_UNICODE);
    exit;
}

$metoda = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($metoda === 'GET') {
    $max = $_GET['max'] ?? '';

    if ($max !== '' && is_numeric($max)) {
        $stmt = $pdo->prepare('SELECT id, nazwa, cena, popularnosc FROM uslugi WHERE cena <= :max ORDER BY id');
        $stmt->execute(['max' => (int) $max]);
        $uslugi = $stmt->fetchAll();
    } else {
        $uslugi = $pdo->query('SELECT id, nazwa, cena, popularnosc FROM uslugi ORDER BY id')->fetchAll();
    }

    odpowiedz(200, $uslugi);
}

header('Allow: GET');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);