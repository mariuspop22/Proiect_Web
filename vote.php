<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Trebuie să fii logat pentru a vota.']);
    exit;
}

if (isset($_POST['id']) && isset($_POST['type'])) {
    $film_id = intval($_POST['id']);
    $type = $_POST['type'];
    $user_id = $_SESSION['user_id'];

   
    $check = $con->prepare("SELECT * FROM voturi_filme WHERE user_id = ? AND film_id = ?");
    $check->bind_param("ii", $user_id, $film_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['error' => 'Ai votat deja acest film.']);
        exit;
    }

    
    $insert = $con->prepare("INSERT INTO voturi_filme (user_id, film_id, tip) VALUES (?, ?, ?)");
    $insert->bind_param("iis", $user_id, $film_id, $type);
    $insert->execute();

    
    if ($type === 'like') {
        $con->query("UPDATE filme SET nr_likeuri = nr_likeuri + 1 WHERE id = $film_id");
    } else {
        $con->query("UPDATE filme SET nr_dislikeuri = nr_dislikeuri + 1 WHERE id = $film_id");
    }

   
    $con->query("UPDATE filme SET recenzie_film = nr_likeuri - nr_dislikeuri WHERE id = $film_id");

    
    $r = $con->query("SELECT nr_likeuri, nr_dislikeuri FROM filme WHERE id = $film_id");
    $f = $r->fetch_assoc();
    echo json_encode(['likeuri' => $f['nr_likeuri'], 'dislikeuri' => $f['nr_dislikeuri']]);
}
?>
