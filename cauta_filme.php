<?php
require_once 'connect.php';

if (isset($_GET['query']) && strlen($_GET['query']) >= 3) {
    $search = mysqli_real_escape_string($con, $_GET['query']);
    $sql = "SELECT * FROM filme WHERE nume_film LIKE '%$search%'";
    $result = mysqli_query($con, $sql);

    $filme = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $filme[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($filme);
}
?>
