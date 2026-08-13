<?php
require "model/Admin.php";
require "model/prof.php";

     function Login($email, $pass){
        $user = Admin\selectByEmail($email);
        if (isset($user)) {
            if ($user["password"] == $pass) {
                $_SESSION["id"] = $user["id"];
                $_SESSION["role"] = "Admin";
                return 2;
            } else {
                return 1;
            }
        }

        $user2 = Prof\selectByEmail($email);
        if (isset($user2)) {
            if ($user2["password"] == $pass) {
                $_SESSION["id"] = $user2["id"];
                $_SESSION["role"] = "Prof";
                return 2;
            } else {
                return 1;
            }
        }

        return 0;
    }


     function register($name, $email, $password, $role) {
    $user = Admin\selectByEmail($email);
    if (isset($user["id"])) {
        return false;
    }
    $user2 = Prof\selectByEmail($email);
    if (isset($user2["id"])) {
        return false;
    }
    if ($role =="Admin"){
        Admin\insert($name, $email, $password);
    }else{
        Prof\InsertData($name, $email, $password);
    }
    return true;
}

    
