<?php
include_once 'connect.php';

if (isset($_POST['login'])) {
    $email = $_POST['email-conectare'];
    $parola = $_POST['password-conectare'];

    $result = $con->query("SELECT * FROM users WHERE gmail='$email'");

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($parola, $user['password'])) {
            
            session_start();
            $_SESSION['user_id'] = $user['id']; 
            header("Location: index.php");
            exit(); 
        }
    }
}
con->close();
?>
