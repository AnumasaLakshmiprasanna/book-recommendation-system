<?php
$servername = "sql204.infinityfree.com";
$username = "if0_40380849";
$password = "ioxTiJWL5haJT";
$dbname = "if0_40380849_books";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
