<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id']) || !isset($_POST['task_id'])){
    exit('error');
}

$user_id = $_SESSION['user_id'];
$task_id = (int)$_POST['task_id'];

$conn->query("UPDATE tasks SET status='Completed' WHERE task_id='$task_id' AND user_id='$user_id'");
echo "success";