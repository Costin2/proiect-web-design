<?php
declare(strict_types=1);
require 'db.php';
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Despre expoziție</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
    <header>
        <div class="logo">SYS.NAV // AVIONICA</div>
        <nav>
            <a href="index.php">ROOT</a>
            <a href="colectie.php">DATABASE</a>
            <a href="despre.php" aria-current="page">INFO</a>
            <a href="contact.php">PING</a>
            <a href="admin.php">ADMIN</a>
            <button type="button" id="btn-tema" class="buton-neon" style="padding:6px 12px;">Temă</button>
        </nav>
    </header>

    <main style="padding: 40px 20px; max-width: 800px; margin: auto;">
        <h1 style="margin-bottom: 20px;">Despre expoziție</h1>
        <p style="margin-bottom: 15px;">Proiectul „Cum găsește un avion drumul. O istorie în 12 instrumente” explorează evoluția navigației aeriene, de la simplele compasuri magnetice la sistemele GPS moderne.</p>
        <p>Această expoziție a fost realizată de Mantopol Mihail-Costin (Grupa 951 GID), sub îndrumarea Prof. Phd.eng. Ionuț-Valentin RADU.</p>
    </main>

    <footer>
        <p>&copy; 2026 MANTOPOL M.C. // TOATE DREPTURILE REZERVATE.</p>
    </footer>
</body>
</html>