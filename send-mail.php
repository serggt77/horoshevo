<?php
$link = mysqli_connect("localhost", "root", "");
mysqli_select_db($link, "veloLudi");

$name = $_POST["name"];
$email = $_POST["email"];
$message = $_POST["message"];

$sql = "INSERT INTO partners (name, email, message) VALUES ('$name', '$email', '$message')";
mysqli_query($link, $sql);

header("Location: /partnerom.php?status=success");
exit;
?>