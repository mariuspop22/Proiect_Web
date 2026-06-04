<?php
require_once 'connect.php';
session_start();


if (!isset($_SESSION['user_id'])) {
    die("Trebuie să fii autentificat pentru a adăuga un comentariu.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $film_id = isset($_POST['id_film']) ? intval($_POST['id_film']) : 0;
    $comentariu = isset($_POST['comentariu']) ? trim($_POST['comentariu']) : '';
    $comentariu_id=$_POST['comentariu_parinte_id'];

    if ($film_id <= 0 || empty($comentariu)) {
        die("Date invalide.");
    }

    $user_id = $_SESSION['user_id'];

    
    $stmt = $con->prepare("
        INSERT INTO comentarii_filme (film_id, user_id,parinte_id, continut, data_adaugare)
        VALUES (?, ?, ?,?, NOW())
    ");
    $stmt->bind_param("iiis", $film_id, $user_id,$comentariu_id, $comentariu);

    if ($stmt->execute()) {
        
        header("Location: film.php?id=" . $film_id);
        exit;
    } else {
        die("Eroare la adăugarea comentariului: " . $stmt->error);
    }
} else {
    die("Metodă nepermisă.");
}
?>