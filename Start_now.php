<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inregistrare</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<h1 class="Numele_siteului" > Upmovie</h1>
<div class="register-container">
  <form action="inregistrare.php" method="POST" class="register-form">
    <h2>Sa-ți începi experiența cu noi e ușor și sigur!</h2>
    <p>Completeaza formularul pentru a-ti putea crea un cont!</p>
    <div class="input-group">
      <i class="fas fa-user"></i>
      <input type="text" name="username" placeholder="Nume utilizator" required>
    </div>

    <div class="input-group">
      <i class="fas fa-envelope"></i>
      <input type="email" name="email" placeholder="Email" required>
    </div>

    <div class="input-group">
      <i class="fas fa-lock"></i>
      <input type="password" name="password" placeholder="Parola" required>
    </div>

    <button type="submit">Inregistreaza-te acum</button>
  </form>
</div>


<style>
.Numele_siteului{
    color:#9db8ff;
    font-family: 'Orbitron', sans-serif;
    padding:0 50px;
    font-size:25px;
}
body {
  background: linear-gradient(to bottom, #2c2c2c, #000);
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  padding: 0;
}

.register-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}

.register-form {
  background: transparent;
  padding:  60px 40px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
  width: 100%;
  max-width: 400px;
  border-radius: 50px;
    box-shadow: 0 0 25px rgba(144, 161, 199, 0.5); 
  box-sizing: border-box; 
}

.register-form h2 {
  text-align: center;
  margin-bottom: 30px;
  color: #9db8ff;
}

.register-form p {
    color: rgb(88, 90, 93);
    font-size: 13px;
}

.input-group {
  position: relative;
  margin-bottom: 12px;
}

.input-group i {
  position: absolute;
  top: 50%;
  left: 14px;
  transform: translateY(-50%);
  color: #999;
}

.input-group input {
  width: 100%;
  padding: 12px 12px 12px 40px;
  border: 1px solid #ccc;
  border-radius: 8px;
  outline: none;
  font-size: 14px;
  background-color: #f5f5f5;
  box-sizing: border-box; 
}

.register-form button {
  width: 100%;
  padding: 12px;
  background-color: #9db8ff;
  color: white;
  font-size: 16px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
  text-align: center; 
}

.register-form button:hover {
  background-color: #8ca6f7; 
}

@media (max-width: 600px) {
  .Numele_siteului{
    font-size:25px;
  }
  .register-form {
    padding: 60px 20px;
    max-width: 100%; 
  }

  .register-form h2 {
    font-size: 18px;
  }

  .register-form p {
    font-size: 12px;
  }
}
</style>

</body>
</html>