<?php

require 'db.php'; 
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colecție - Instrumente Aviatice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php">Acasă</a> | <a href="colectie.php">Colecție</a> | <a href="despre.php">Despre</a>
        </nav>
    </header>
    
    <main>
        <h1>Colecția noastră (12 exponate)</h1>
        <div class="colectie-grid">
            <?php
            // Interogare pentru a aduce exponatele
            $stmt = $pdo->query("SELECT * FROM exponat");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '<div class="card">';
                // Imaginea (asigură-te că ai un folder 'imagini' cu pozele)
                echo '<img src="' . htmlspecialchars($row['imagine']) . '" alt="Poza ' . htmlspecialchars($row['nume']) . '" style="width:100%;">';
                echo '<h3>' . htmlspecialchars($row['nume']) . '</h3>';
                echo '<p>An: ' . htmlspecialchars($row['an']) . '</p>';
                // Link către pagina de detaliu
                echo '<a href="exponat.php?id=' . $row['id'] . '" style="color: #E07A1F;">Vezi detalii</a>';
                echo '</div>';
            }
            ?>
        </div>
    </main>
</body>
</html>