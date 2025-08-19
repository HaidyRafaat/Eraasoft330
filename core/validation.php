<?php

function validateRequired($value, $fieldName)
{
    return empty($value) ? "$fieldName is required" : null;
}

function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? null : "Invalid Email";
}


function validatePassword($password)
{
    if (strlen($password) < 6) {
        return "Password must be at least 6 characters ";
    }
    if (!preg_match("/[A-Z]/", $password)) {
        return "Password must contain at least one uppercase letter";
    }
    if (!preg_match("/[a-z]/", $password)) {
        return "Password must contain at least one lowercase letter";
    }
    if (!preg_match("/[0-9]/", $password)) {
        return "Password must contain at least one number";
    }
    return null;
}

function validatePasswordMatch($password, $confirm_password)
{
    return $password === $confirm_password ? null : "Password and confirm password don't match";
}

function validateRegister($name, $email, $password, $confirm_password)
{
    $errors = [];

    if ($error = validateRequired($name, "name")) $errors[] = $error;
    if ($error = validateRequired($email, "email")) $errors[] = $error;
    if ($error = validateRequired($password, "password")) $errors[] = $error;
    if ($error = validateRequired($confirm_password, "confirm password")) $errors[] = $error;

    if (!empty($errors)) {
        return $errors;
    }

    if ($error = validateEmail($email)) $errors[] = $error;
    if ($error = validatePassword($password)) $errors[] = $error;
    if ($error = validatePasswordMatch($password, $confirm_password)) $errors[] = $error;

    return $errors;
}

//---------------------------
//login
function validateLogin($email, $password){
    $errors = [];
    
   
    if ($error = validateRequired($email, "Email")) {
        $errors[] = $error;
    }

    if ($error = validateRequired($password, "Password")) {
        $errors[] = $error;
    }


    if (!empty($email) && $error = validateEmail($email)) {
        $errors[] = $error;
    }

    return $errors;
}
//------------------------------------
//contact

function validateContact($name, $email, $message){
    $errors = [];
    if ($error = validateRequired($name, "Name")) $errors[] = $error;
    if ($error = validateRequired($email, "Email")) $errors[] = $error;
    if ($error = validateRequired($message, "Message")) $errors[] = $error;
    if (!empty($email) && $error = validateEmail($email)) $errors[] = $error;
    return $errors;
}

?>






    

