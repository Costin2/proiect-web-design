<?php
require 'db.php';

// Preluăm ID-ul din URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Căutăm exponatul în baza de date
$stmt = $pdo->prepare("SELECT * FROM exponat WHERE id = ?");
$stmt->execute([$id]);
$exponat = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$exponat) {
    die("Exponatul nu a fost găsit!");
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($exponat['nume']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Meniu de navigare -->
    
    <main style="display: flex; gap: 20px; padding: 20px;">
        <div class="poza-mare">
            <img src="<?= htmlspecialchars($exponat['imagine']) ?>" alt="<?= htmlspecialchars($exponat['nume']) ?>" width="400">
        </div>
        <div class="informatii">
            <h1><?= htmlspecialchars($exponat['nume']) ?></h1>
            <p><strong>An:</strong> <?= htmlspecialchars($exponat['an']) ?></p>
            <p><strong>Origine:</strong> <?= htmlspecialchars($exponat['origine']) ?></p>
            <p><strong>Descriere:</strong> <?= htmlspecialchars($exponat['descriere']) ?></p>
        </div>
    </main>
</body>
</html>