<?php
require_once "config.php";
$stmt = $pdo->query("SELECT * FROM recenze ORDER BY created_at DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
    <html lang="cs">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recenze her</title>
    <link rel="stylesheet" href="style.css">
</head>
    <body>
    <div class="container">
        <h1>Recenze PC her</h1>

<form action="save.php" method="POST" id="form" class="form-box">
<div class="row">
    <input type="text" name="jmeno" placeholder="Jméno" required>
    <input type="email" name="email" placeholder="E-mail" required>
</div>
<input type="text" name="nazev" placeholder="Název hry" required>

    <div class="rating">
        <span data-value="1">★</span>
        <span data-value="2">★</span>
        <span data-value="3">★</span>
        <span data-value="4">★</span>
        <span data-value="5">★</span>
    </div>
    <input type="hidden" name="hodnoceni" id="ratingInput">
    <textarea name="popis" placeholder="Text recenze" required></textarea>
    <div class="buttons">
        <button type="submit">Odeslat recenzi</button>
        <button type="reset" class="secondary">Vymazat</button>
    </div>
</form>
<hr>
    <div class="cards">
        <?php foreach($data as $row): ?>
            <div class="card">
                <div class="card-top">
                 <h3><?php echo htmlspecialchars($row["nazev"]); ?></h3>
                 <span class="stars"><?php echo str_repeat("★", $row["hodnoceni"]); ?></span>
            </div>
    <p class="author"><?php echo htmlspecialchars($row["jmeno"]); ?></p>
    <p><?php echo htmlspecialchars($row["popis"]); ?></p>
    </div>
    <?php endforeach; ?>
</div>
</div>
<script src="script.js"></script>
</body>
</html>