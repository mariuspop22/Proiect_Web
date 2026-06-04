
<?php
include_once 'connect.php';
session_start();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upmovie</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=search" />
  <link rel="icon" href="images/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
</head>
<body>
  <div class="meniu_navigare">
  <div class="pozitionare">
  <nav class="navbar">
    <div class="navbar-title">Upmovie</div>
    <div class="navbar-menu-and-button">
    <div class="navbar-menu">
      <a href="index.php">Acasă</a>
      <a href="despre.html">Despre</a>
      <a href="#">Cont</a>
      <a href="#">Contact</a>
      
    </div>
    <?php
  if (isset($_SESSION['user_id'])) {
      echo '<a class="conectare-button" href="logout.php" id="Conectare-Deconectare-buton" >Deconectare</a>';
  } else {
      echo '<a class="conectare-button" href="conectare.php" id="Conectare-Deconectare-buton">Conectare</a>';
  }
?>

</div>
    
    <button class="buton-navigare" id="toggleMeniu">
  <div class="bar"></div>
  <div class="bar"></div>
  <div class="bar"></div>
</button>
   
    
  </nav>
</div>
</div>

  <div class="background-section">

    <div class="overlay">

      <div class="content">
        <?php
        
       
      if (isset($_SESSION['user_id'])) {
        $stmt="SELECT username FROM users WHERE id=".$_SESSION['user_id'];
        $result=mysqli_query($con,$stmt);
        if ($row = mysqli_fetch_assoc($result)) {
        $username = htmlspecialchars($row['username']);
       echo '<h1 class="text-la-conectare">Bine ai venit, ' . $username . '! Ce vrei să vizionezi azi?</h1>';

        echo '<div class="search-bar">';
        echo '<span class=" search-icon material-symbols-outlined">search</span>';
        echo '<input class="search-input-class" type="search" name="search" id="search-input-id" placeholder="Cauta" oninput="filtreazaFilmeAjax()" >';
        echo '</div>';
        echo '<div id="rezultate-filme" class="grid-filme"></div>';

    }
  }
      else{
         
       echo '<h1>Upmovie - Locul perfect pentru a descoperi și viziona cele mai noi filme, direct de pe canapeaua ta</h1>';
        
        echo '<a class="start-button" href="Start_now.php"  >Start now</a>';
      }
      ?>
      </div>
    
    </div>
  </div>


<div class="Filme_noi_adaugate">
  <div class="pozitionare">
    <h1>Ultimele Filme adaugate</h1>
  <div class="wrapper" id="filmWrapper">
   
  </div>
  </div>
</div>

  <?php
 
 
  $filme=[];
  $sql="SELECT * FROM filme;";
  $result=mysqli_query($con,$sql);
  if(mysqli_num_rows($result)>0){
    while($row=mysqli_fetch_assoc($result)){
      $filme[]=$row; 
    }
  }
  
  echo "<script> const filme= " . json_encode($filme) . ";</script>";

  $filme_bune = [];
$sql_top = "SELECT * FROM filme ORDER BY recenzie_film DESC LIMIT 5;";
$result_top = mysqli_query($con, $sql_top);
if (mysqli_num_rows($result_top) > 0) {
    while ($row = mysqli_fetch_assoc($result_top)) {
        $filme_bune[] = $row;
    }
}
echo "<script> const filmeBune = " . json_encode($filme_bune) . ";</script>";

  ?>


</div>


<div class="cele_mai_bune_filme">
<div class="pozitionare">
<h1> Cele mai apreciate filme</h1>
<div class="content_filme_bune">

</div>
</div>
</div>

  <footer>
    <div class="footer_content">
    <div class="footer-links">
      <a href="http://csac.ulbsibiu.ro/">csac</a>
      <a href=" https://scanstart.ro/"> scanstart.ro</a>
      <a href="https://www.instagram.com/cie.engineering_ulbs/?hl=en">cie.engineering</a>
    </div>
    <div class="social">
      <a href="#"><i class="fab fa-facebook fa-2x"></i></a>
      <a href="#"><i class="fab fa-instagram fa-2x"></i></a>
     
    </div>
    <p>&copy; 2025 Upmovie. Toate drepturile rezervate.</p>
    </div>
  </footer>
  
  <script>

let currentindex = 0;

function afiseazaFilm(index) {
  const film = filme[index];
  const afisarefilm = document.getElementById('filmWrapper');
  afisarefilm.style.backgroundImage = `url('images/${film.imagine_film}')`; 

  afisarefilm.innerHTML = `
   <div class="overlay_2">
      <div class="continut_2">
        <h1 class="numele_filmului">${film.nume_film}</h1>
        <div class="an_tip_film">
          <span class="an_film">${film.an_lansare}</span>
          <span class="tip_film">${film.tip_film}</span>
        </div>
        <p class="descriere_film">${film.descriere_film}</p>
        <a class="vizionare_film_buton" href="film.php?id=${film.id}">Vizionează acum</a>
      </div>
    </div>`;


}


afiseazaFilm(currentindex);


setInterval(() => {
  currentindex = (currentindex + 1) % filme.length;
  afiseazaFilm(currentindex);
}, 3000);

const containerFilmeBune = document.querySelector(".content_filme_bune");

filmeBune.forEach((film, index) => {
  const card = document.createElement("div");
  card.classList.add("film_card");

  
  card.innerHTML = `<a href="film.php?id=${film.id}">
    <div class="top-number">${index + 1}</div> 
    <img src="images/${film.imagine_poster}" alt="film">
    </a>
  `;

  containerFilmeBune.appendChild(card);
});


  



const butonNavigare = document.getElementById("toggleMeniu");
  const navbarMenu = document.querySelector(".navbar-menu");

  butonNavigare.addEventListener("click", () => {
    navbarMenu.classList.toggle("active");
  });


function filtreazaFilmeAjax() {
  const query = document.getElementById("search-input-id").value;

  if (query.length >= 3) {
    fetch(`cauta_filme.php?query=${encodeURIComponent(query)}`)
      .then(response => response.json())
      .then(data => {
        const container = document.getElementById("rezultate-filme");
        container.innerHTML = "";

        data.forEach(film => {
          const card = document.createElement("div");
          card.classList.add("card-film");

card.innerHTML = `
  <div class="info">
    <h3>${film.nume_film}</h3>
    <p>${film.an_lansare} • ${film.tip_film}</p>
    <p>${film.descriere_film.slice(0, 100)}...</p>
    <a href="film.php?id=${film.id}">Vizionează</a>
  </div>
  <img src="images/${film.imagine_poster}" alt="${film.nume_film}">
`;

          container.appendChild(card);
        });
      })
      .catch(error => {
        console.error("Eroare la căutare:", error);
      });
  } else {
    document.getElementById("rezultate-filme").innerHTML = "";
  }
}



</script>
</body>
</html>