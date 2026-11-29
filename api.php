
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
        $stmt = $pdo->prepare(
            'SELECT id, nazwa, cena, popularnosc
             FROM uslugi WHERE cena <= :max ORDER BY id'
        );
        $stmt->execute(['max' => (int) $max]);
        odpowiedz(200, $stmt->fetchAll());
    }

    odpowiedz(200, $pdo->query(
        'SELECT id, nazwa, cena, popularnosc FROM uslugi ORDER BY id'
    )->fetchAll());
}

if ($metoda === 'POST') {
    session_start();

    if (empty($_SESSION['uzytkownik'])) {
        odpowiedz(401, ['blad' => 'Brak autoryzacji.']);
    }

    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
        odpowiedz(415, ['blad' => 'Wymagany format JSON.']);
    }

    $dane = json_decode(file_get_contents('php://input'), true);

    if (
        !is_array($dane) ||
        !isset($dane['nazwa'], $dane['cena']) ||
        !is_string($dane['nazwa']) ||
        !is_numeric($dane['cena'])
    ) {
        odpowiedz(400, ['blad' => 'Nieprawidłowe dane.']);
    }

    $nazwa = trim($dane['nazwa']);
    $cena = (int) $dane['cena'];

    if ($nazwa === '' || mb_strlen($nazwa) > 100 || $cena <= 0) {
        odpowiedz(400, ['blad' => 'Podaj poprawną nazwę i cenę.']);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO uslugi (nazwa, cena) VALUES (:nazwa, :cena)'
    );
    $stmt->execute([
        'nazwa' => $nazwa,
        'cena' => $cena
    ]);

    odpowiedz(201, [
        'id' => (int) $pdo->lastInsertId(),
        'nazwa' => $nazwa,
        'cena' => $cena
    ]);
}

header('Allow: GET, POST');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);
