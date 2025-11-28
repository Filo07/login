<?php
$username = $_POST['username'] ?? null;
$password = $_POST['password'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST" action="">
    <label>Användarnamn:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Lösenord:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Skicka</button>
</form>

<hr>

<?php if ($username && $password): ?>
    <h3>Du skickade in:</h3>
    <p><strong>Användarnamn:</strong> <?= htmlspecialchars($username) ?></p>
    <p><strong>Lösenord:</strong> <?= htmlspecialchars($password) ?></p>
<?php endif; ?>
    
</body>
</html>