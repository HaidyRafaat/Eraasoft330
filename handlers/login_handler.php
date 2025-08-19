<?php
include "../core/validation.php";
include "../core/function.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $errors= validateLogin($email, $password);
    if (!empty($errors)) {
        setMessages("danger", implode("<br>", $errors));
        header("Location: ../login.php");
        exit;
    }

    if (loginInfo($email, $password)) {
        setMessages("success", "Login successfully!");
        header("Location: ../index.php");
        exit;
    } else {
        setMessages("danger", "Invalid email or password");
        header("Location: ../register.php");
        exit;
    }
}

