<?php
//session_start();
function setMessages($type, $message){
    $_SESSION['message']=[
        "type"=> $type,
        "message"=> $message,
    ];
}
function showMessages(){
    if(isset($_SESSION['message'])){
        $type= $_SESSION['message']['type'];
         $message= $_SESSION['message']['message'];
         echo "<div class='alert alert-$type'>$message</div>";
         unset($_SESSION['message']);
        
    }
}

$userJsonFile = __DIR__ . "/../data/user.json";


if (!file_exists($userJsonFile)) {
    file_put_contents($userJsonFile, json_encode([]));
}

function registerUser($name, $email, $password) {
    global $userJsonFile;

    $userDataJson = file_get_contents($userJsonFile);
    $users = json_decode($userDataJson, true);

    if (!is_array($users)) {
        $users = [];
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $newUser = [
        "name" => $name,
        "email" => $email,
        "password" => $hashedPassword,
    ];

    $users[] = $newUser;
    file_put_contents($userJsonFile, json_encode($users, JSON_PRETTY_PRINT));

    return true;
}

//-----------------------------------------------
//login
function loginInfo($email , $password){
    global $userJsonFile; 

    if (!file_exists($userJsonFile)) {
        return false; 
    }

    $jsondata = file_get_contents($userJsonFile);
    $users = json_decode($jsondata, true);

    if (!is_array($users)) {
        return false; 
    }

    foreach($users as $user){
        if($user['email'] === $email && password_verify($password, $user['password'])){
            $_SESSION['user'] = [
                "name" => $user['name'],
                "email" => $user['email'],
            ];
            return true;
        }
    }
    return false;
}
//------------------------------------------
//contact
function saveContactMessage($name, $email, $message) {
    $file = __DIR__ . "/data/contact.json"; 

    // لو الملف مش موجود أعمله
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    // نقرأ البيانات القديمة
    $data = json_decode(file_get_contents($file), true);

    if (!$data) {
        $data = [];
    }

    // الرسالة الجديدة
    $newMessage = [
        "name" => $name,
        "email" => $email,
        "message" => $message,
    ];

    // نضيفها عالقديم
    $data[] = $newMessage;

    // نخزن تاني
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    return true;
}
