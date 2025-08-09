<?php
// server_php/get_run_pose.php
header('Content-Type: application/json; charset=utf-8');
require 'db_connect.php';

$q = $conn->query("SELECT id, pose_data, status FROM poses ORDER BY id DESC LIMIT 1");
echo json_encode($q->fetch_assoc() ?: ["id"=>0,"pose_data"=>"","status"=>0]);
