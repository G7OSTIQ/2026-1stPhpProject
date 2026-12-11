<?php
    $serverRoot = $_SERVER ['DOCUMENT_ROOT']. "/2026-1stPhpProject4/dbProject/";

     require_once "./includes/dbh.php";
    require_once "./includes/functions.php";

    if(!isset($_POST["submit"])){
        header("location: ../../register.php")
        exit();
    }
    else{
        print_r($_Post)
        $username = $_POST["username"];
        $firstName = $_POST["firstName"];
        $lastName = $_POST["lastName"];
        $dob = $_POST["dob"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $confirmPassword = $_POST["confirmPassword"];


        $error = "";
        if(emptyRegistrationInput($username,$firstName, $lastName,$dob, $email, $password, $confirmPassword)){
            $error = $error."emptyinput=true& ";
        }
        if(!passwordsMatch($password, $confirmPassword)){
            $error = $error."passworddonotmatch=true& ";
        }
        if(invalidUsername($username)){
            $error = $error."invalidusername=true& ";
        }
         if(invalidEmail($email)){
            $error = $error."invalidemail=true& ";
        }

        if($error !=""){
            header("location: ../../register.php?success==false&{$error}");
        exit();
        }

        //make a ui to saw the error at the bottom of the submit button by using GET whil show a successful ui




        register($conn,$username, $firstName,$lastName, $dob, $email, $password);
    }
?>