<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])) exit;
$user_id = $_SESSION['user_id'];

if(isset($_POST['task_id'])){
    $task_id = intval($_POST['task_id']);
    $conn->query("INSERT INTO sessions (user_id, task_id, session_time) VALUES ('$user_id','$task_id',NOW())");
}
?>