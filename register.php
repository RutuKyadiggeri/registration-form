<?php
include 'connect.php';

if(isset($_POST['submit']))
{
    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $dob       = $_POST['dob'];
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (firstname, lastname, email, phone, dob, password)
            VALUES ('$firstname', '$lastname', '$email', '$phone', '$dob', '$password')";

    if($conn->query($sql) === TRUE){
        // REDIRECT
        header("Location: success.html");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>