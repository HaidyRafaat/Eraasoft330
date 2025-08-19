<?php
//var_dump($_POST);
session_start();
include "../core/validation.php";
include "../core/function.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    $errors = validateRegister($name, $email, $password, $confirm_password);
    if (!empty($errors)) {
        setMessages("danger", implode("<br>", $errors));
        header("Location: ../register.php");
        exit; 
    }

    if (registerUser($name, $email, $password)) {
        $_SESSION['user'] = [
            "name" => $name,
            "email" => $email,
        ];

        setMessages("success", "Registered successfully! You are now logged in.");
        header("Location: ../index.php");
        exit; 
    } else {
        setMessages("danger", "Registration failed. Please try again.");
        header("Location: ../register.php");
        exit; 
    }
}
?>

