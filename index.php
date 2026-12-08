<?php
declare(strict_types=1);
require 'db.php';
$exponate =$pdo->query("SELECT * FROM exponat LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Navigație // Avionica</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
    <header>
        <div class="logo">SYS.NAV // AVIONICA</div>
        <nav>
            <a href="index.php" aria-current="page">ROOT</a>
            <a href="colectie.php">DATABASE</a>
            <a href="despre.php">INFO</a>
            <a href="contact.php">PING</a>
            <a href="admin.php">ADMIN</a>
            <button type="button" id="btn-tema" class="buton-neon" style="padding:6px 12px;">Temă</button>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>Cum găsește un avion drumul</h1>
            <p>&gt; Inițializare sistem... 12 module instrumentale găsite.</p>
            <a href="colectie.php" class="buton-neon">Accesează Baza de Date</a>
        </section>

        <section class="recomandari">
            <h2 class="titlu-sectiune">Log Exponate Recente</h2>
            <div class="colectie-grid">
                <?php foreach ($exponate as$row): ?>
                    <article class="card">
                        <img src="<?= htmlspecialchars($row['imagine']) ?>" alt="<?= htmlspecialchars($row['nume']) ?>">
                        <h3><?= htmlspecialchars($row['nume']) ?></h3>
                        <p>AN_FABRICATIE: <?= htmlspecialchars((string)$row['an']) ?></p>
                        <a href="exponat.php?id=<?= (int)$row['id'] ?>" class="buton-neon">Detalii //</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 MANTOPOL M.C. // TOATE DREPTURILE REZERVATE.</p>
    </footer>
</body>
</html>