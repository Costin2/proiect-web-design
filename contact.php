<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Aviație & Navigație</div>
        <nav>
            <a href="index.php">Acasă</a>
            <a href="colectie.php">Colecție</a>
            <a href="despre.php">Despre</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>

    <main>
        <div class="form-container">
            <h2>Contactează-ne</h2>
            <p style="margin-bottom: 20px; color: #666;">Ai întrebări despre expoziție? Scrie-ne un mesaj mai jos.</p>
            <form action="#" method="POST">
                <label for="nume">Numele tău:</label>
                <input type="text" id="nume" name="nume" required>

                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" required>

                <label for="mesaj">Mesaj:</label>
                <textarea id="mesaj" name="mesaj" rows="5" required></textarea>

                <button type="submit" class="buton-portocaliu">Trimite mesajul</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Mantopol Mihail-Costin. Proiect Web Design.</p>
    </footer>
</body>
</html>