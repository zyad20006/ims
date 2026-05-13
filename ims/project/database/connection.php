<?php
 
$servername='localhost';
$username='root';
$password='';
//connectiong to database
try{
$conn = new PDO("mysql:host=$servername;dbname=inventory", $username, $password);
//set PDO error
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(\Exception $e){
      $error_message= $e->getMessage();


}
?>