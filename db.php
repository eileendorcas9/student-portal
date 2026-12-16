<?php
$host = "fdb1029.awardspace.net";
$user = "4809031_db";
$password = "12854Chess";
$dbname = "4809031_db";

$conn = new mysqli($host, $user, $password, $dbname);

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}
?>