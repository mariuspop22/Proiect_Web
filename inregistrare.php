<?php

$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "proiect_web";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Conexiunea a eșuat: " . $conn->connect_error);
}


$nume_utilizator = $_POST['username'];
$email = $_POST['email'];
$parola = $_POST['password'];


$parola_hash = password_hash($parola, PASSWORD_DEFAULT);


$sql = "INSERT INTO users (username, gmail, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nume_utilizator, $email, $parola_hash);

if ($stmt->execute()) {
    echo "Cont creat cu succes!";
} else {
    echo "Eroare: " . $stmt->error;
}

header("Location: index.php"); 
$stmt->close();
$conn->close();
?>