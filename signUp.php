<?php
// Start session to store user info
session_start();

// Database connection
$host = "localhost"; // your host
$user = "root";      // your database username
$pass = "";          // your database password
$db   = "ecommerce_watch_db"; // your database name

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if (isset($_POST['signup'])) {
    // Get and sanitize form inputs
    $fname = $conn->real_escape_string(trim($_POST['fname']));
    $lname = $conn->real_escape_string(trim($_POST['lname']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = trim($_POST['password']);
    $cpassword = trim($_POST['cpassword']);

    // Check if passwords match
    if ($password !== $cpassword) {
        echo "Passwords do not match!";
        exit;
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $checkEmail->store_result();

    if ($checkEmail->num_rows > 0) {
        echo "Email already exists!";
        exit;
    }

    // Insert new user into database
    $stmt = $conn->prepare("INSERT INTO user (fname, lname, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fname, $lname, $email, $hashedPassword);

    try {
    if ($stmt->execute()) {
        // Store user info in session
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['user_name'] = $fname;

        // Redirect to dashboard
        header("Location: dashboard.php");
        exit;
    }
} catch (mysqli_sql_exception $e) {
    // Check if error is duplicate email
    if (strpos($e->getMessage(), "Duplicate entry") !== false) {
        echo "<script>alert('This email is already registered! Please login.');</script>";
    } else {
        echo "Error: " . $e->getMessage();
    }
}


    $stmt->close();
    $checkEmail->close();
}

$conn->close();
?>
