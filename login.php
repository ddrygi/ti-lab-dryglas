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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU90FeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEWIH" crossorigin="anonymous">
</head>
<body class="bg-light">
    <main class="container py-5" style="max-width: 420px;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-3">Logowanie do panelu</h1>

                <?php if ($blad !== ''): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($blad) ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label for="login" class="form-label">Login</label>
                        <input id="login" name="login" type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="haslo" class="form-label">Hasło</label>
                        <input id="haslo" name="haslo" type="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Zaloguj</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
