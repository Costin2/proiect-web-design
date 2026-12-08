<?php
declare(strict_types=1);
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt =$pdo->prepare("SELECT * FROM exponat WHERE id = :id");
$stmt->execute(['id' =>$id]);
$exponat =$stmt->fetch();

if (!$exponat) {
    http_response_code(404);
    exit('Exponatul nu a fost găsit!');
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($exponat['nume']) ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
    <header>
        <div class="logo">SYS.NAV // AVIONICA</div>
        <nav>
            <a href="index.php">ROOT</a>
            <a href="colectie.php">DATABASE</a>
            <a href="despre.php">INFO</a>
            <a href="contact.php">PING</a>
            <a href="admin.php">ADMIN</a>
            <button type="button" id="btn-tema" class="buton-neon" style="padding:6px 12px;">Temă</button>
        </nav>
    </header>

    <main>
        <article class="detalii-container">
            <div class="poza-mare">
                <img src="<?= htmlspecialchars($exponat['imagine']) ?>"
                     alt="<?= htmlspecialchars($exponat['nume']) ?>"
                     width="400"
                     class="deschide-lightbox">
                <p style="font-size:0.85rem; color:var(--text-secundar); margin-top:8px;">Clic pe imagine pentru mărire</p>
            </div>
            <div class="informatii" style="flex:1; min-width:260px;">
                <h1><?= htmlspecialchars($exponat['nume']) ?></h1>
                <p style="margin:15px 0;"><strong>An:</strong> <?= htmlspecialchars((string)$exponat['an']) ?></p>
                <p style="margin:15px 0;"><strong>Origine:</strong> <?= htmlspecialchars($exponat['origine']) ?></p>
                <p style="margin:15px 0;"><strong>Descriere:</strong> <?= htmlspecialchars($exponat['descriere']) ?></p>
                <a href="colectie.php" class="buton-neon" style="margin-top:20px;">&larr; Înapoi la colecție</a>
            </div>
        </article>
    </main>

    <dialog id="lightbox" class="lightbox">
        <figure>
            <img src="" alt="">
            <figcaption style="margin-bottom:12px;"></figcaption>
        </figure>
        <button type="button" id="inchide-lb" class="buton-neon">Închide</button>
    </dialog>

    <footer>
        <p>&copy; 2026 MANTOPOL M.C. // TOATE DREPTURILE REZERVATE.</p>
    </footer>
</body>
</html>