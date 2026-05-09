<?php
// Connection
$conn = new mysqli('localhost', 'root', '', 'c1220606');

if ($conn->connect_error) {
    die ("Connection Failed: " . $conn->connect_error);
}


?>