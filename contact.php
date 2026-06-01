<?php

$conn = mysqli_connect("localhost","root","","portfolio_db");

if(!$conn){
die("Connection Failed");
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contacts(name,email,message)
VALUES('$name','$email','$message')";

mysqli_query($conn,$sql);

echo "<h2>Data Inserted Successfully</h2>";

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Contact Form</title>

<style>

body{
background-color:black;
color:white;
text-align:center;
font-family:Arial;
}

input, textarea{
width:60%;
padding:10px;
margin:10px;
border-radius:5px;
}

button{
padding:10px 20px;
background-color:cyan;
border:none;
font-size:18px;
cursor:pointer;
}

</style>

</head>

<body>

<h1>Contact Form</h1>

<form method="POST">

<input type="text" name="name" placeholder="Enter Name" required>

<br>

<input type="email" name="email" placeholder="Enter Email" required>

<br>

<textarea name="message" placeholder="Enter Message" required></textarea>

<br>

<button type="submit">Submit</button>

</form>

</body>
</html>