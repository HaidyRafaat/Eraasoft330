<?php
session_start();
include "../core/function.php";
include "../core/validation.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);


    $errors = validateContact($name, $email, $message);

    if (!empty($errors)) {
        setMessages("danger", implode("<br>", $errors));
        header("Location: ../contact.php");
        exit;
    }

    if (saveContact($name, $email, $message)) {
        setMessages("success", "Your message has been sent successfully!");
        header("Location: ../contact.php");
        exit;
    } else {
        setMessages("danger", "Failed to send your message. Try again later.");
        header("Location: ../contact.php");
        exit;
    }
}
