<?php
declare(strict_types=1);
require 'db.php';

$eroare = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifica_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Cerere invalidă.');
    }
    $username = trim($_POST['username'] ?? '');
    $parola   = $_POST['parola'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM utilizator WHERE username = :u");
    $stmt->execute(['u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($parola, $user['parola_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_user'] = $user['username'];
        header('Location: admin.php', true, 303);
        exit;
    }
    $eroare = 'Date de autentificare incorecte.';
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentificare Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="form-container">
        <h1>Autentificare Admin</h1>
        <?php if ($eroare): ?><p class="eroare"><?= htmlspecialchars($eroare) ?></p><?php endif; ?>
        <form method="POST">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
            <label for="username">Utilizator:</label>
            <input type="text" id="username" name="username" required>
            <label for="parola">Parolă:</label>
            <input type="password" id="parola" name="parola" required>
            <button type="submit" class="buton-neon">Intră</button>
        </form>
        <p style="margin-top:20px;"><a href="index.php" style="color:var(--neon-verde);">← Înapoi la site</a></p>
    </main>
</body>
</html>