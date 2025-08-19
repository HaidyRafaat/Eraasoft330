<?php
session_start();
require_once "../core/function.php"; // الفانكشن موجودة هنا

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        saveContactMessage($name, $email, $message);
        $_SESSION['success'] = "✅ تم إرسال رسالتك بنجاح";
    } else {
        $_SESSION['error'] = "⚠️ من فضلك املأ كل الحقول";
    }

  
   header("Location: /contact.php"); 
    exit;
}


