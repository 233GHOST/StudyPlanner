<?php
session_start();
include 'config.php';
if (!isset($_SESSION['user_id'])) { exit(); }
if (!isset($_GET['task_id'])) { exit(); }

$user_id = $_SESSION['user_id'];
$task_id = $_GET['task_id'];

$conn->query("UPDATE tasks SET status='Completed' WHERE task_id='$task_id' AND user_id='$user_id'");
?>