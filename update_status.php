<?php
// server_php/update_status.php
require 'db_connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { http_response_code(400); echo "Missing id"; exit; }

$ok = $conn->query("UPDATE poses SET status = 0 WHERE id = $id");
http_response_code($ok ? 200 : 500);
echo $ok ? "OK" : "FAIL";
