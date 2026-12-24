<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        header("Location: index.php?error=empty_fields");
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = mysqli_prepare($connexion, "INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $hash);
        mysqli_stmt_execute($stmt);

        $_SESSION['user_id']   = mysqli_insert_id($connexion);
        $_SESSION['user_name'] = $name;
        header("Location: ../index.php?success=registered");
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) {
            header("Location: ../index.php?error=email_exists");
        } else {
            header("Location: ../index.php?error=db_error");
        }
    }
    exit;
}
?>