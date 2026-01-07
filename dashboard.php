<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
}

$theme = $_COOKIE['theme'] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo $theme; ?>">
    <h2>Welcome to Student Dashboard</h2>
    <a href="preference.php">Change Theme</a><br><br>
    <a href="logout.php">Logout</a>
</body>
</html>
