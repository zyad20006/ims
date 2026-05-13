<?php 
session_start();
if(isset($_SESSION['user'])) header('location: dashboard.php');
$error_message='';
if ($_POST) {  
  include('database/connection.php');
$username=$_POST['username'];
$password=$_POST['password'];
$query='SELECT * FROM users WHERE users.email="'. $username .'" AND users.password="'. $password.' " LIMIT 1';
$stmt=$conn->prepare($query);
$stmt->execute();

if($stmt->rowCount()>0 ){
  $stmt->setFetchMode(PDO::FETCH_ASSOC);
$user=$stmt->fetchALL()[0];
//Captures data of currently login users
$_SESSION['user']= $user;
header('location:dashboard.php');

}else $error_message="please make sure that username and password are correct";

}
?>




<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css" />
    <link rel="stylesheet" href="css/all.min.css" />
  </head>
  <body>   
    
<?php if(!empty($error_message)){
  ?>
      <div class="errorMessage">
      <p style="color:red;position:absolute; top: 20%; background-color:#a94442; width:100% text-align:center"><strong>ERROR:</strong><?= $error_message ?></p>
    </div> 
    <?php
}?>



 
      
      
    
    <div class="container">
      <div class="form-box">
        <form action="login.php" method="POST">
          <h2>Login</h2>

          <div class="input-box">
            <div class="in">
              <input type="text" id="name" name="username"  required />
              <label for="name">Username</label>
            </div>
            <i class="fa-regular fa-user"></i>
          </div>

          <div class="input-box">
            <div class="in">
<input 
type="password" 
name="password" 
required 
pattern="^[A-Za-z0-9]{8,}$"
title="Minimum 8 characters, letters and numbers only">              <label for="pass">Password</label>
            </div>
            <i class="fa-solid fa-lock"></i>
          </div>
          <button  class="btn">Log in</button>
        </form>
      </div>
    </div>
  </body>
</html>
