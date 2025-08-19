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

$contactJsonFile = __DIR__ . "/../data/contact.json";
if (!file_exists($contactJsonFile)) file_put_contents($contactJsonFile, json_encode([]));

function saveContact($name, $email, $message){
    global $contactJsonFile;
    $contacts = json_decode(file_get_contents($contactJsonFile), true);
    if (!is_array($contacts)) $contacts = [];
    $contacts[] = [
        "name"=>$name,
        "email"=>$email,
        "message"=>$message,
        "date"=>date("Y-m-d H:i:s")
    ];
    return file_put_contents($contactJsonFile, json_encode($contacts, JSON_PRETTY_PRINT));
}
//---------------------------------------------------
//checkout
function validateCheckout($name, $email, $address, $phone){
    $errors = [];
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email";
    if (empty($address)) $errors[] = "Address is required";
    if (empty($phone)) $errors[] = "Phone is required";
    return $errors;
}

function saveCheckout($name, $email, $address, $phone, $notes){
    $dataFile = __DIR__ . "/../data/checkout.json";
    if (!file_exists($dataFile)) file_put_contents($dataFile, json_encode([]));
    
    $checkoutData = json_decode(file_get_contents($dataFile), true);
    $checkoutData[] = [
        "name" => $name,
        "email" => $email,
        "address" => $address,
        "phone" => $phone,
        "notes" => $notes,
        "date" => date("Y-m-d H:i:s")
    ];
    return file_put_contents($dataFile, json_encode($checkoutData, JSON_PRETTY_PRINT));
}

?>

