<?php
declare(strict_types=1);
require 'db.php';

$exponate =$pdo->query("SELECT * FROM exponat ORDER BY an ASC")->fetchAll();
$origini  =$pdo->query("SELECT DISTINCT origine FROM exponat ORDER BY origine")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colecție - Instrumente Aviatice</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
    <header>
        <div class="logo">SYS.NAV // AVIONICA</div>
        <nav>
            <a href="index.php">ROOT</a>
            <a href="colectie.php" aria-current="page">DATABASE</a>
            <a href="despre.php">INFO</a>
            <a href="contact.php">PING</a>
            <a href="admin.php">ADMIN</a>
            <button type="button" id="btn-tema" class="buton-neon" style="padding:6px 12px;">Temă</button>
        </nav>
    </header>

    <main>
        <h1 class="titlu-sectiune">Colecția noastră</h1>

        <form id="filtre-colectie" class="filtre-bar" onsubmit="return false;">
            <input type="search" name="q" placeholder="Caută instrument..." aria-label="Caută instrument">
            <select name="origine" aria-label="Filtrează după origine">
                <option value="">Toate originile</option>
                <?php foreach ($origini as$orig): ?>
                    <option value="<?= htmlspecialchars($orig) ?>"><?= htmlspecialchars($orig) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="perioada" aria-label="Filtrează după perioadă">
                <option value="">Toți anii</option>
                <option value="vechi">Înainte de 1940</option>
                <option value="modern">După 1940</option>
            </select>
        </form>

        <p id="stare-colectie" aria-live="polite" style="text-align:center; color:var(--text-secundar);"></p>

        <div id="grid-exponate" class="colectie-grid">
            <?php foreach ($exponate as$row): ?>
                <article class="card">
                    <img src="<?= htmlspecialchars($row['imagine']) ?>" alt="<?= htmlspecialchars($row['nume']) ?>">
                    <h3><?= htmlspecialchars($row['nume']) ?></h3>
                    <p>An: <?= htmlspecialchars((string)$row['an']) ?> \vert{} Origine: <?= htmlspecialchars($row['origine']) ?></p>
                    <a href="exponat.php?id=<?= (int)$row['id'] ?>" class="buton-neon">Detalii //</a>
                </article>
            <?php endforeach; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 MANTOPOL M.C. // TOATE DREPTURILE REZERVATE.</p>
    </footer>
</body>
</html>