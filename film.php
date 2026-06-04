<?php
require_once 'connect.php';
session_start(); 


if (!isset($_SESSION['user_id'])) {
    header("Location: conectare.php"); 
    exit(); 
}


if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

   
    $stmt = $con->prepare("SELECT * FROM filme WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    
    if ($result->num_rows > 0) {
        $film = $result->fetch_assoc();
    } else {
        die("Film invalid.");
    }
} else {
    die("ID film invalid.");
}
?>


<!DOCTYPE html>
<html lang="ro">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8" />
    <title><?php echo htmlspecialchars($film['nume_film']); ?> - Vizionare</title>
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
     <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=search" />
    <style>
 
body {
  min-height: 100vh;
  margin: 0;
  background: linear-gradient(to bottom, rgb(21, 20, 20), #000);
  /*font-family: Arial, sans-serif;*/
   font-family: 'Orbitron', sans-serif;
  font-size: 16px;
  color: white;
}

.container {
  display: flex;
  justify-content: center;
  padding: 10px;
}

.content-container {
  width: 100%;
  max-width: 1000px;
  
}

.image-wrapper {
  position: relative;
  width: 100%;
  height: 400px;
  background-image: url('images/<?php echo htmlspecialchars($film['imagine_film']); ?>');
  background-size: cover;
  background-position: center;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 0 25px rgba(144, 161, 199, 0.3);
}

.image-overlay {
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background-color: rgba(0, 0, 0, 0.7);
  z-index: 1;
}

.image-text {
  position: absolute;
  bottom: 15px;
  left: 15px;
  z-index: 2;
}

.image-text h2 {
  font-size: 28px;
  margin: 0 0 5px;
  text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.8);
}

.image-text p {
  font-size: 14px;
  color: #aaa;
  margin: 0;
}

.descriere-container {
  margin: 20px 0;
}

.descriere-container p {
  font-size: 16px;
  line-height: 1.6;
  white-space: pre-wrap;
  color:rgb(111, 111, 111);
  
}

.Trailer-title {
  color: rgb(108, 9, 14);
  font-size: 24px;
  font-weight: bold;
  margin: 20px 0 10px;
}

video {
  width: 100%;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

.vote-buttons {
  display: flex;
  justify-content: center;
  gap: 40px;
  margin: 30px 0;
  flex-wrap: wrap;
}

.vote-block {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.vote-btn {
  background-color: #111;
  border: none;
  border-radius: 50%;
  padding: 15px;
  cursor: pointer;
  transition: background 0.3s, transform 0.2s;
}

.vote-btn:hover {
  background-color: #222;
  transform: scale(1.1);
}

.vote-btn svg {
  fill: white;
  width: 28px;
  height: 28px;
}

.vote-number {
  margin-top: 8px;
  font-size: 18px;
}

.container-comentarii h1 {
  color: white;
  font-size: 25px;
  margin-bottom: 20px;
}

.Comentarii {
  background-color: #111;
  border-radius: 8px;
  padding: 15px;
}
.comentariu, .subcomentariu {
  background: #222;
  color: white;
  padding: 10px;
  margin-bottom: 15px;
  border-radius: 8px;
}

.comentariu-header {
  display: flex;
  align-items: center;
  margin-bottom: 5px;
}

.avatar {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  margin-right: 8px;
}

.reactii {
  margin-top: 8px;
}

.reactii button {
  background: none;
  border: none;
  font-size: 18px;
  cursor: pointer;
  color: white;
  margin-right: 5px;
}

.form-subcomentariu {
  margin-top: 10px;
}

.form-subcomentariu input {
  padding: 6px;
  width: 70%;
}

.form-subcomentariu button {
  padding: 6px 12px;
  margin-left: 5px;
}

.subcomentarii {
  margin-top: 10px;
  margin-left: 20px;
}
.vote-buttonscomentarii {
  display: flex;
  justify-content: center;
  gap: 20px;
  flex-wrap: wrap;
}

.vote-block-comentarii {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.vote-btn-comentariu {
  background-color: #111;
  border: none;
  border-radius: 50%;
  padding: 10px;
  cursor: pointer;
  transition: background 0.3s, transform 0.2s;
}

.vote-btn-comentariu:hover {
  background-color: #222;
  transform: scale(1.1);
}

.vote-btn-comentariu svg {
  fill: white;
  width: 15px;
  height: 15px;
}

.vote-number {
  margin-top: 8px;
  font-size: 18px;
}
.input-cometariu{

  width:50%;
  padding:15px 25px;
  background-color:transparent;
  border-radius:25px;
  border:2px solid white;
  margin-left:10px;
  font-weight:bold;
  font-size:13px;
  color:white;

}
.trimite-btn{
  padding:10px 35px;
  border-radius:20px;
  background-color:white;
  color:black;
  font-weight:bold;
  border :1px solid white;
  margin-left:20px;
}
.trimite-btn:hover{
  padding:10px 27px;
  transition:0.3s;

}
.adauga-comentariu{
  margin-top:20px;
}


@media (max-width: 768px) {
  .image-wrapper {
    height: 280px;
  }

  .image-text h2 {
    font-size: 22px;
  }

  .image-text p {
    font-size: 12px;
  }

  .Trailer-title {
    font-size: 20px;
  }

  .vote-btn {
    padding: 12px;
  }

  .vote-number {
    font-size: 16px;
  }
}

@media (max-width: 576px) {
    .content-container{
        padding:0px;
    }
  .image-wrapper {
    height: 200px;
  }

  .image-text h2 {
    font-size: 15px;
  }
  .image-text p{
    font-size:10px;
  }

  

  .descriere-container p {
    font-size: 12px;
    
  }
  .descriere-container{
    margin-top:10px;
    margin-bottom:10px;
  }
  

  .Trailer-title {
    font-size: 20px;
  }

  .vote-buttons {
    gap: 25px;
    margin-top:10px;
    margin-bottom:10px;
    
  }
.vote-btn{
  padding:10px;
}
.vote-btn svg{
  width:20px;
  height:20px;
}
.vote-number{
  margin-top:5px;
  font-size:12px;
}
.container-comentarii h1{
  font-size:20px;
}
.comentariu-box{
  padding:10px;
}
.comentariu-content{
  font-size:12px;
}


}

    </style>
</head>
<body>
<div class=container>
    <div class="content-container">
<div class="image-wrapper">
    <div class="image-overlay"></div>
    <div class="image-text">
        <h2><?php echo htmlspecialchars($film['nume_film']); ?></h2>
        <p><?php echo htmlspecialchars($film['an_lansare']); ?> • <?php echo htmlspecialchars($film['tip_film']); ?></p>
    </div>
</div>

<div class="descriere-container">
    <p><?php echo htmlspecialchars($film['descriere_film']); ?></p>
    <h2 class="Trailer-title">Trailer</h1>
</div>

<video id="video-player" controls autoplay muted >
    <source src="videos/<?php echo htmlspecialchars($film['videoclip_film']); ?>" type="video/mp4" />
    Browserul tău nu suportă videoclipul.
</video>

<div class="vote-buttons">
    <div class="vote-block">
        <button onclick="voteFilm('like')" class="vote-btn" title="Like">
            <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" width="32" height="32">
                <path d="M2 10h4v12H2zm20-1c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L13.17 1 6.59 7.59C6.22 7.95 6 8.45 6 9v10c0 1.1.9 2 2 2h9c.82 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-1z"/>
            </svg>
        </button>
        <span id="like-count" class="vote-number"><?php echo $film['nr_likeuri']; ?></span>
    </div>

    <div class="vote-block">
        <button onclick="voteFilm('dislike')" class="vote-btn" title="Dislike">
            <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" width="32" height="32">
                <path d="M2 14h4V2H2zm20 1c0 1.1-.9 2-2 2h-6.31l.95 4.57.03.32c0 .41-.17.79-.44 1.06L13.17 23 6.59 16.41C6.22 16.05 6 15.55 6 15V5c0-1.1.9-2 2-2h9c.82 0 1.54.5 1.84 1.22l3.02 7.05c.09.23.14.47.14.73v3z"/>
            </svg>
        </button>
        <span id="dislike-count" class="vote-number"><?php echo $film['nr_dislikeuri']; ?></span>
    </div>
</div>

<div class="container-comentarii">
  <h1>Comentarii</h1>
  <div class="sectiune-comentarii">
    <div class="comentarii-film">
<?php

require_once 'connect.php';
$film_id=isset($_GET['id']) ? intval($_GET['id']) :0;

$sql="SELECT * FROM comentarii_filme WHERE film_id=".$film_id;

$result=mysqli_query($con,$sql);
 if(mysqli_num_rows($result)>0){
    while($row=mysqli_fetch_assoc($result)){
       $comentariu=$row;
$user_id = $comentariu['user_id'];
    $sql_user = "SELECT username FROM users WHERE id = " . $user_id;
    $result_user = mysqli_query($con, $sql_user);
    $user = mysqli_fetch_assoc($result_user);

    
    echo '
    <div class="comentariu-box" style="background:#111; border-radius:20px; padding:25px; margin-bottom:15px; box-shadow: 0 0 25px rgba(144, 161, 199, 0.3);">
        <div class="comentariu-header" style="display:flex; align-items:center; gap:10px;">
            <div class="user-icon" style="width:40px; height:40px; border-radius:50%; background:#333; display:flex; justify-content:center; align-items:center; font-size:18px; color:white;">
                👤
            </div>
            <div>
                <div style="color:white; font-weight:bold;">' . htmlspecialchars($user['username']) . '</div>
                <div style="font-size:12px; color:gray;">' . htmlspecialchars($comentariu['data_adaugare']) . '</div>
            </div>
        </div>

        <div class="comentariu-content" style="margin-top:10px; color:#ccc;">
            ' . htmlspecialchars($comentariu['continut']) . '
        </div>

        <div class="comentariu-actiuni" style="margin-top:10px; display:flex; align-items:center; gap:20px;">
            <div class="vote-buttonscomentarii">
    <div class="vote-block-comentariu" >
        <button class="vote-btn-comentariu" onclick="voteComentariu('. $comentariu['id'] . ', \'like\')" title="Like">

            <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" width="15" height="15">
                <path d="M2 10h4v12H2zm20-1c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L13.17 1 6.59 7.59C6.22 7.95 6 8.45 6 9v10c0 1.1.9 2 2 2h9c.82 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-1z"/>
            </svg>
        </button>
       <span id="like-count-' . $comentariu['id'] . '"> ' . $comentariu['numar_likeruri'] . '</span>
    </div>

    <div class="vote-block-comentariu">
        <button class="vote-btn-comentariu" onclick="voteComentariu('. $comentariu['id'] . ', \'dislike\')" title="Dislike">
            <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" width="15" height="15">
                <path d="M2 14h4V2H2zm20 1c0 1.1-.9 2-2 2h-6.31l.95 4.57.03.32c0 .41-.17.79-.44 1.06L13.17 23 6.59 16.41C6.22 16.05 6 15.55 6 15V5c0-1.1.9-2 2-2h9c.82 0 1.54.5 1.84 1.22l3.02 7.05c.09.23.14.47.14.73v3z"/>
            </svg>
        </button>
        <span id="dislike-count-' . $comentariu['id'] . '"> ' . $comentariu['numar_dislikeuri'] . '</span>
    </div>
</div>
        </div>

    </div>
    ';
    }
  }
?>


    
  
        </div>
    </div>
 
</div>
  

    <div class="adauga-comentariu">
  <form method="post" action="adauga_comentariu.php">
    <input type="hidden" name="id_film" value="<?= $id ?>">
    
    <input type="text" name="comentariu" class="input-cometariu" placeholder="Scrie un comentariu..." required>

    <button class="trimite-btn" type="submit">Trimite</button>
  </form>
</div>

  </div>
</div>


    </div>
    </div>
    <script>
function voteFilm(type) {
    const filmId = <?php echo $id; ?>;

    fetch('vote.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${filmId}&type=${type}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
        } else {
            document.getElementById('like-count').textContent = data.likeuri;
            document.getElementById('dislike-count').textContent = data.dislikeuri;
        }
    })
    .catch(error => console.error('Eroare vot:', error));
}


function voteComentariu(id, type) {
    fetch('vote_comentariu.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id) + '&type=' + encodeURIComponent(type)
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
        } else {
            
            document.getElementById('like-count-' + id).textContent = data.likeuri;
            document.getElementById('dislike-count-' + id).textContent = data.dislikeuri;
        }
    })
    .catch(error => console.error('Eroare:', error));
}


</script>




</body>
</html>
