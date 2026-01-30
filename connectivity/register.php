<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Hash the password before saving
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if username already exists
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('Username already taken'); window.location.href='createnewaccount.html';</script>";
    } else {
        $sql = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $sql->bind_param("ss", $username, $hashedPassword);

        if ($sql->execute()) {
            echo "<script>alert('Account created successfully! Please login.'); window.location.href='finalloggin.html';</script>";
        } else {
            echo "<script>alert('Error creating account'); window.location.href='createnewaccount.html';</script>";
        }
    }
}
?>
