<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Navigație // Avionica</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">SYS.NAV // AVIONICA</div>
        <nav>
            <a href="index.php">ROOT</a>
            <a href="colectie.php">DATABASE</a>
            <a href="despre.php">INFO</a>
            <a href="contact.php">PING</a>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>Cum găsește un avion drumul</h1>
            <p>> Inițializare sistem... 12 module instrumentale găsite.</p>
            <a href="colectie.php" class="buton-neon">Accesează Baza de Date</a>
        </section>

        <section class="recomandari">
            <h2 class="titlu-sectiune">Log Exponate Recente</h2>
            <div class="colectie-grid">
                <?php
                $stmt = $pdo->query("SELECT * FROM exponat LIMIT 3");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo '<div class="card">';
                    echo '<img src="' . htmlspecialchars($row['imagine']) . '" alt="' . htmlspecialchars($row['nume']) . '">';
                    echo '<h3>' . htmlspecialchars($row['nume']) . '</h3>';
                    echo '<p>AN_FABRICATIE: ' . htmlspecialchars($row['an']) . '</p>';
                    echo '<a href="exponat.php?id=' . $row['id'] . '" class="buton-neon" style="padding: 8px 15px; font-size: 0.9rem;">Detalii //</a>';
                    echo '</div>';
                }
                ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 MANTOPOL M.C. // TOATE DREPTURILE REZERVATE.</p>
    </footer>
</body>
</html>