
<?php
require 'auth.php';
require 'baza.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['akcja'] ?? '') === 'usun') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {
        $stmt = $pdo->prepare('DELETE FROM uslugi WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    header('Location: admin.php');
    exit;
}

$uslugi = $pdo->query(
    'SELECT id, nazwa, cena FROM uslugi ORDER BY id DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel CMS – Szprycha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="admin.php">Szprycha CMS</a>
            <div class="d-flex align-items-center gap-3">
                <span class="navbar-text text-light">
                    <?= htmlspecialchars($_SESSION['uzytkownik']) ?>
                </span>
                <a class="btn btn-outline-light btn-sm" href="index.php">Strona główna</a>
                <a class="btn btn-outline-warning btn-sm" href="wyloguj.php">Wyloguj</a>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        <h1 class="h3 mb-4">Panel zarządzania cennikiem</h1>

        <div id="status-dodawania" class="mb-3" role="status"></div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Lista usług</h2>
                        <div class="table-responsive">
                            <table class="table table-striped align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Usługa</th>
                                        <th class="text-end">Cena</th>
                                        <th class="text-end">Akcja</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-uslug">
                                    <?php foreach ($uslugi as $usluga): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
                                            <td class="text-end"><?= (int) $usluga['cena'] ?> zł</td>
                                            <td class="text-end">
                                                <form method="post" class="d-inline">
                                                    <input type="hidden" name="akcja" value="usun">
                                                    <input type="hidden" name="id" value="<?= (int) $usluga['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Usuń</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Dodaj usługę</h2>
                        <form id="formularz-dodawania">
                            <div class="mb-3">
                                <label for="nazwa" class="form-label">Nazwa</label>
                                <input id="nazwa" name="nazwa" type="text"
                                       class="form-control" required maxlength="100">
                            </div>
                            <div class="mb-3">
                                <label for="cena" class="form-label">Cena (zł)</label>
                                <input id="cena" name="cena" type="number"
                                       min="1" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                Dodaj
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="admin.js"></script>
</body>
</html>
