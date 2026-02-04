<?php

// $server="localhost";
// $username="root";
// $password="";

// $con = mysqli_connect($server,$username,$password);

// if(!$con){
//     die("cunnection to database is fail due to..".mysqli_connect_error());
// }
// echo "Success connection to db";

$gmail = $_POST['gmail'];
 $pass= $_POST['pass'];

 $conn = new mysqli('localhost','root','','login');
 if($conn->connect_error){
     die('connection Failde:'.$conn->connect_error);
 }else{
 $stmt = $conn->prepare("inseri into registration(gmail,pass) values(?,?)");
 $stmt->bind_param("ss",$gmail,$pass);
 $stmt->execute();
 echo "login successfully...";
 
 $stmt->close();
 $conn->close();
 }
 

?>