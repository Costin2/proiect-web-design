<?php
declare(strict_types=1);
require 'db.php';

$erori = [];
$nume  = trim($_POST['nume'] ?? '');
$email = trim($_POST['email'] ?? '');
$mesaj = trim($_POST['mesaj'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifica_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Cerere invalidă (CSRF).');
    }

    if ($nume === '' || mb_strlen($nume) > 100) {
        $erori['nume'] = 'Introdu un nume valid (max. 100 caractere).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erori['email'] = 'Adresa de e-mail nu este validă.';
    }
    if ($mesaj === '' || mb_strlen($mesaj) < 5) {
        $erori['mesaj'] = 'Mesajul trebuie să aibă cel puțin 5 caractere.';
    }

    if (!$erori) {
        $stmt = $pdo->prepare("INSERT INTO mesaj (nume, email, mesaj) VALUES (:nume, :email, :mesaj)");
        $stmt->execute(['nume' => $nume, 'email' => $email, 'mesaj' => $mesaj]);
        $_SESSION['flash'] = 'Mulțumim! Mesajul tău a fost salvat în Cartea de oaspeți.';
        header('Location: contact.php', true, 303);
        exit;
    }
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartea de oaspeți / Contact</title>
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
            <a href="contact.php" aria-current="page">PING</a>
            <a href="admin.php">ADMIN</a>
            <button type="button" id="btn-tema" class="buton-neon" style="padding:6px 12px;">Temă</button>
        </nav>
    </header>

    <main>
        <div class="form-container">
            <h1 style="margin-bottom:20px;">Cartea de oaspeți</h1>
            <?php if ($flash): ?>
                <p class="succes" role="status"><?= htmlspecialchars($flash) ?></p>
            <?php endif; ?>

            <form method="POST" novalidate>
                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">

                <label for="nume">Numele tău:</label>
                <input type="text" id="nume" name="nume" required value="<?= htmlspecialchars($nume) ?>"
                       <?= isset($erori['nume']) ? 'aria-invalid="true" aria-describedby="err-nume"' : '' ?>>
                <?php if (isset($erori['nume'])): ?><p id="err-nume" class="eroare"><?= htmlspecialchars($erori['nume']) ?></p><?php endif; ?>

                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email) ?>"
                       <?= isset($erori['email']) ? 'aria-invalid="true" aria-describedby="err-email"' : '' ?>>
                <?php if (isset($erori['email'])): ?><p id="err-email" class="eroare"><?= htmlspecialchars($erori['email']) ?></p><?php endif; ?>

                <label for="mesaj">Mesaj:</label>
                <textarea id="mesaj" name="mesaj" rows="5" required
                          <?= isset($erori['mesaj']) ? 'aria-invalid="true" aria-describedby="err-mesaj"' : '' ?>><?= htmlspecialchars($mesaj) ?></textarea>
                <?php if (isset($erori['mesaj'])): ?><p id="err-mesaj" class="eroare"><?= htmlspecialchars($erori['mesaj']) ?></p><?php endif; ?>

                <button type="submit" class="buton-neon">Trimite mesajul</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 MANTOPOL M.C. // TOATE DREPTURILE REZERVATE.</p>
    </footer>
</body>
</html>