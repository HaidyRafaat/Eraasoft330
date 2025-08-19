<?php
session_start();
include "../core/function.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $notes = $_POST['notes'];

    $errors = validateCheckout($name, $email, $address, $phone);
    //var_dump($errors);
   // exit;

    if(!empty($errors)){
        setMessages("danger", implode("<br>", $errors));
        header("Location: ../checkout.php");
        exit;
    }

    saveCheckout($name, $email, $address, $phone, $notes);
    setMessages("success", "Your order has been placed successfully!");
    header("Location: ../checkout.php");
    exit;
}
?>
