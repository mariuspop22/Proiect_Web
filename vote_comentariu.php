<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Trebuie să fii logat pentru a vota.']);
    exit;
}

if (isset($_POST['id']) && isset($_POST['type'])) {
    $comentariu_id = intval($_POST['id']);
    $type = $_POST['type'];
    $user_id = $_SESSION['user_id'];

    if (!in_array($type, ['like', 'dislike'])) {
        echo json_encode(['error' => 'Tip de vot invalid.']);
        exit;
    }

   
    $stmt = $con->prepare("SELECT * FROM voturi_comentarii WHERE user_id = ? AND comentariu_id = ?");
    $stmt->bind_param("ii", $user_id, $comentariu_id);
    $stmt->execute();
    $rezultat = $stmt->get_result();

    if ($rezultat->num_rows > 0) {
        echo json_encode(['error' => 'Ai votat deja acest comentariu.']);
        exit;
    }

    
    $insert = $con->prepare("INSERT INTO voturi_comentarii (user_id, comentariu_id, tip) VALUES (?, ?, ?)");
    $insert->bind_param("iis", $user_id, $comentariu_id, $type);
    $insert->execute();

    
    if ($type === 'like') {
        $con->query("UPDATE comentarii_filme SET numar_likeruri = numar_likeruri + 1 WHERE id = $comentariu_id");
    } else {
        $con->query("UPDATE comentarii_filme SET numar_dislikeuri = numar_dislikeuri + 1 WHERE id = $comentariu_id");
    }

    
    $r = $con->query("SELECT numar_likeruri, numar_dislikeuri FROM comentarii_filme WHERE id = $comentariu_id");
    $f = $r->fetch_assoc();
    echo json_encode([
        'likeuri' => $f['numar_likeruri'],
        'dislikeuri' => $f['numar_dislikeuri']
    ]);
}
?>
