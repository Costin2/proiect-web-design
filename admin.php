<?php
declare(strict_types=1);
require 'db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifica_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Cerere invalidă (CSRF).');
    }

    $actiune = $_POST['actiune'] ?? '';
    if ($actiune === 'adauga') {
        $stmt = $pdo->prepare("INSERT INTO exponat (nume, an, origine, imagine, descriere, id_categorie) VALUES (:n, :a, :o, :i, :d, 1)");
        $stmt->execute([
            'n' => trim($_POST['nume'] ?? ''),
            'a' => (int)($_POST['an'] ?? 1950),
            'o' => trim($_POST['origine'] ?? 'Global'),
            'i' => trim($_POST['imagine'] ?? 'imagini/compas.jpg'),
            'd' => trim($_POST['descriere'] ?? ''),
        ]);
    } elseif ($actiune === 'sterge') {
        $stmt = $pdo->prepare("DELETE FROM exponat WHERE id = :id");
        $stmt->execute(['id' => (int)($_POST['id'] ?? 0)]);
    }
    header('Location: admin.php', true, 303);
    exit;
}

$exponate = $pdo->query("SELECT * FROM exponat ORDER BY id DESC")->fetchAll();
$mesaje   = $pdo->query("SELECT * FROM mesaj ORDER BY creat_la DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panou Administrare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">ADMIN // <?= htmlspecialchars($_SESSION['admin_user']) ?></div>
        <nav>
            <a href="index.php">Înapoi la site</a>
            <a href="logout.php">Deconectare</a>
        </nav>
    </header>

    <main style="max-width:1000px; margin:30px auto; padding:0 20px;">
        <section class="form-container" style="max-width:100%;">
            <h2>Adaugă Exponat Nou</h2>
            <form method="POST">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                <input type="hidden" name="actiune" value="adauga">
                <label for="nume">Nume instrument:</label>
                <input type="text" id="nume" name="nume" required>
                <label for="an">An:</label>
                <input type="number" id="an" name="an" required>
                <label for="origine">Origine:</label>
                <input type="text" id="origine" name="origine" required>
                <label for="imagine">Cale imagine (ex. imagini/compas.jpg):</label>
                <input type="text" id="imagine" name="imagine" value="imagini/compas.jpg" required>
                <label for="descriere">Descriere:</label>
                <textarea id="descriere" name="descriere" rows="3" required></textarea>
                <button type="submit" class="buton-neon">Salvează Exponat</button>
            </form>
        </section>

        <section style="margin-top:40px;">
            <h2>Exponate existente (<?= count($exponate) ?>)</h2>
            <?php foreach ($exponate as $ex): ?>
                <div style="display:flex; justify-content:space-between; align-items:center; padding:10px; border-bottom:1px solid var(--border-color);">
                    <span><strong><?= htmlspecialchars($ex['nume']) ?></strong> (<?= (int)$ex['an'] ?>)</span>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                        <input type="hidden" name="actiune" value="sterge">
                        <input type="hidden" name="id" value="<?= (int)$ex['id'] ?>">
                        <button type="submit" class="buton-neon" style="padding:4px 10px;">Șterge</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </section>

        <section style="margin-top:40px;">
            <h2>Mesaje din Cartea de oaspeți (<?= count($mesaje) ?>)</h2>
            <?php foreach ($mesaje as $m): ?>
                <article style="background:var(--bg-card); padding:15px; margin-bottom:10px; border:1px solid var(--border-color);">
                    <strong><?= htmlspecialchars($m['nume']) ?></strong> (<?= htmlspecialchars($m['email']) ?>) — <small><?= htmlspecialchars($m['creat_la']) ?></small>
                    <p><?= htmlspecialchars($m['mesaj']) ?></p>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>