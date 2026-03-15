<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])) exit;
$user_id = $_SESSION['user_id'];

$labels = [];
$data = [];

for($i=6;$i>=0;$i--){
    $date = date('Y-m-d', strtotime("-$i days"));
    $dayname = date('D', strtotime($date));
    $count = $conn->query("SELECT COUNT(*) as cnt FROM sessions WHERE user_id='$user_id' AND DATE(session_time)='$date'")->fetch_assoc()['cnt'];
    $labels[] = $dayname;
    $data[] = $count;
}

echo json_encode([
    "labels"=>$labels,
    "data"=>$data
]);
?>