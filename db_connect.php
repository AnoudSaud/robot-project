<?php
// server_php/db_connect.php
// Update these if you changed MySQL credentials or DB name.
$host = "localhost";
$user = "root";
$pass = "";
$name = "robot_db";

$conn = new mysqli($host, $user, $pass, $name);
if ($conn->connect_error) {
  http_response_code(500);
  die("DB error");
}
$conn->set_charset("utf8mb4");
