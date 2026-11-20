<?php
session_start();
require 'baza.php';

$blad = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $haslo = $_POST['haslo'] ?? '';

    $stmt = $pdo->prepare('SELECT login, haslo_hash FROM uzytkownicy WHERE login = :login');
    $stmt->execute(['login' => $login]);
    $uzytkownik = $stmt->fetch();

    if ($uzytkownik && password_verify($haslo, $uzytkownik['haslo_hash'])) {
        session_regenerate_id(true);
        $_SESSION['uzytkownik'] = $uzytkownik['login'];
        header('Location: admin.php');
        exit;
    }

    $blad = 'Błędny login lub hasło.';
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logowanie – Szprycha</title>
</head>
<body>
    <main>
        <h1>Logowanie do panelu</h1>

        <?php if ($blad !== ''): ?>
            <p><?= htmlspecialchars($blad) ?></p>
        <?php endif; ?>

        <form method="post">
            <div>
                <label for="login">Login</label>
                <input id="login" name="login" type="text" required>
            </div>
            <div>
                <label for="haslo">Hasło</label>
                <input id="haslo" name="haslo" type="password" required>
            </div>
            <button type="submit">Zaloguj</button>
        </form>
    </main>
</body>
</html>
