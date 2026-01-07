<?php
session_start();
require "db.php";

if (isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT password FROM students WHERE student_id=?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($storedhash);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        if (password_verify($password, $storedhash)) {
            $_SESSION['logged_in'] = true;
            header("Location: dashboard.php");
        } else {
            echo "Invalid password";
        }
    } else {
        echo "User not found";
    }
}
?>

<form method="post">
    <input type="text" name="student_id" placeholder="Student ID" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button name="login">Login</button>
</form>
