<?php
session_start();

// Connect to database
$pdo = new PDO("mysql:host=localhost;dbname=connect_pro", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $agreed_policy = isset($_POST["policy"]) ? 1 : 0;

    // Basic validation
    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: register.php?status=fail&msg=" . urlencode("All fields are required."));
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.php?status=fail&msg=" . urlencode("Invalid email format."));
        exit;
    }

    if ($password !== $confirm_password) {
        header("Location: register.php?status=fail&msg=" . urlencode("Passwords do not match."));
        exit;
    }

    if (strlen($password) < 8 || !preg_match('/[\d\W]/', $password)) {
        header("Location: register.php?status=fail&msg=" . urlencode("Password must be at least 8 characters and include numbers or symbols."));
        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database securely
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, agreed_policy) VALUES (?, ?, ?, ?)");
    try {
        $stmt->execute([$full_name, $email, $password_hash, $agreed_policy]);
        header("Location: register.php?status=success&msg=" . urlencode("Account created successfully! You can now log in."));
        exit;
    } 
    catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header("Location: register.php?status=fail&msg=" . urlencode("Email already registered."));
        } else {
            header("Location: register.php?status=fail&msg=" . urlencode("Registration failed. Please try again."));
        }
        exit;
    }
}
?>
