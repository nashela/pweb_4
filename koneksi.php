<?php
date_default_timezone_set('Asia/Jakarta');

// $servername = "192.168.10.253";
// $username = "a112415711";
// $password = "polke001";
// $db = "a112415711";

$servername = "localhost";
$username = "root";
$password = "";
$db = "webdailyjournal";

//create connection
$conn = new mysqli($servername,$username,$password,$db);

//check connection
if($conn->connect_error){
	die("Connection failed : ".$conn->connect_error);
}

// echo "Connected successfully<hr>";
?>