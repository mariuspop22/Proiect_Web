<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <title>Conectare</title>
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
</head>
<body>
<div class="title">Upmovie</div>
<div class="pagina-conectare">
<div class="container">
    
    <div class="form-content">

    <form action="verificare-conectare.php" method="POST"> 
<h2>Conectare</h2>
<i class="fas fa-user"></i>
<div class="input-group">
      <i class="fas fa-envelope"></i>
      <input type="email" name="email-conectare" placeholder="Email" required>
    </div>

    <div class="input-group">
      <i class="fas fa-lock"></i>
      <input type="password" name="password-conectare" placeholder="Parola" required>
    </div>
    <button type="submit" class="conectare-button" name="login">Conectare</button>
    <p class="form-content-paragraf" >Nu ai un cont deja? <a href="Start_now.php">Inregistreaza-te</a></p>

    </form>
</div>
</div>
</div>
<style>
    .title{
        color:#9db8ff;
        font-size:25px;
        font-family: 'Orbitron', sans-serif;
        padding:20px;
        margin-left:30px;
    }

    
 body {
  min-height: 100vh;
  margin: 0;
  background: linear-gradient(to bottom, #2c2c2c, #000);
  display: flex;
  flex-direction: column;
}

.pagina-conectare {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
}

.form-content {
    max-width: 300px;
    text-align: center;
    padding: 40px;
    
    border-radius: 50px;
    box-shadow: 0 0 25px rgba(144, 161, 199, 0.5); 
}
h2{
    color:white;
    font-size:30px;
    
}
.container{
    display:flex;
    justify-content:center;
    align-items:center;

}
.conectare-button{
    width:100%;
    padding:8px 20px;
    border-radius:8px;
    color:white;
    background-color:#9db8ff ;
    font-size:15px;
    border:0px;
    
    
}
.fa-user{
    font-size:20px;
    padding:10px;
    border:2px solid white;
    border-radius:25px;
    margin-bottom:15px;
    color:white;
}
.input-group {
  position: relative;
  margin-bottom: 15px;
}

.input-group i {
  position: absolute;
  top: 50%;
  left: 14px;
  transform: translateY(-50%);
  color: white;
}

.input-group input {
  width: 100%;
  padding: 12px 12px 12px 40px;
  border: 1px solid white;
  border-radius: 8px;
  outline: none;
  font-size: 14px;
  background-color:transparent;
  box-sizing: border-box;
  color:white;
   
}
p{
    color:white;
}
@media (max-width: 576px) {
    .container{
        width:100%;
        
    }
    .form-content{
        width:100%;
    }
.title{
    font-size:25px;
}
.form-content h2{
    font-size:25px;
}
.form-content{
    padding:60px 20px;
}
.fa-user{
    font-size:18px;
    padding:5px;
    margin-bottom:15px;
}
.input-group{
    margin-bottom:10px;

}
.input-group input{
    font-size:10px;
}
.conectare-button{
    font-size:12px;

}
.form-content-paragraf{
    font-size:14px;
}
}
    </style>
    
</body>
</html>