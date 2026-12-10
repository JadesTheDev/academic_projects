<?php
session_start();
// Store the name in a cookie and the date of birth in the session.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    setcookie('name', trim($_POST['name'] ?? ''), time() + 86400);
    $_SESSION['birthdate'] = trim($_POST['birthdate'] ?? '');
    header('Location: data_entry.php');
    exit;
}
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
    <h2>Store your name in a cookie and birthdate in the Session</h2>
    <form method="POST">
        <p><label for="name"><strong>Name:</strong></label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"></p>
        <p><label for="birthdate"><strong>Date of Birth:</strong></label>
        <input type="text" id="birthdate" name="birthdate" value="<?= htmlspecialchars($birthdate, ENT_QUOTES, 'UTF-8') ?>"></p>
        <input type="submit" value="Submit">
    </form>
    <br>
    <a href="data_display.php">Show Data Display Page</a>
</body>
</html>
