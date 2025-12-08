<?php
session_start();

$conn = new mysqli("localhost", "root", "", "ecommerce_watch_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check email exists
    $stmt = $conn->prepare("SELECT id, fname, lname, password FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If no user found
    if ($result->num_rows == 0) {
        $_SESSION['login_error'] = "Email not found!";
        header("Location: login.html");
        exit();
    }

    $user = $result->fetch_assoc();

    // Verify password
    if (!password_verify($password, $user['password'])) {
        $_SESSION['login_error'] = "Incorrect password!";
        header("Location: login.html");
        exit();
    }

    // SUCCESS → Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['fname'] = $user['fname'];
    $_SESSION['lname'] = $user['lname'];

    // Redirect to dashboard
    header("Location: dashboard.php");
    exit();
}
?>
