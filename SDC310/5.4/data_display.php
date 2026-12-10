<?php
session_start();
$name = $_COOKIE['name'] ?? '';
$birthdate = $_SESSION['birthdate'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jade Powell Wk 5 Performance Assessment</title>
</head>
<body>
    <h2>The Name in the Cookie is: <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h2>
    <h2>The Birthdate in the Session is: <?= htmlspecialchars($birthdate, ENT_QUOTES, 'UTF-8') ?></h2>
    <br>
    <a href="data_entry.php">Back to Data Entry Page</a>
</body>
</html>
