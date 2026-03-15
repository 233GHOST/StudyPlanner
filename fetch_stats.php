<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])) exit;

$user_id = $_SESSION['user_id'];

// Total tasks
$total_tasks = $conn->query("SELECT COUNT(*) as cnt FROM tasks WHERE user_id='$user_id'")->fetch_assoc()['cnt'];

// Completed tasks
$completed_tasks = $conn->query("SELECT COUNT(*) as cnt FROM tasks WHERE user_id='$user_id' AND status='Completed'")->fetch_assoc()['cnt'];

// Pending tasks
$pending_tasks = $conn->query("SELECT COUNT(*) as cnt FROM tasks WHERE user_id='$user_id' AND status='Pending'")->fetch_assoc()['cnt'];

// Total Pomodoro sessions
$total_sessions = $conn->query("SELECT COUNT(*) as cnt FROM sessions WHERE user_id='$user_id'")->fetch_assoc()['cnt'];

// Weekly total (last 7 days)
$weekly_total = $conn->query("SELECT COUNT(*) as cnt FROM sessions WHERE user_id='$user_id' AND DATE(session_time) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)")->fetch_assoc()['cnt'];

// Most productive day of week
$prod_day_res = $conn->query("SELECT DAYNAME(session_time) as day, COUNT(*) as cnt FROM sessions WHERE user_id='$user_id' GROUP BY day ORDER BY cnt DESC LIMIT 1")->fetch_assoc();
$most_productive = $prod_day_res ? $prod_day_res['day'] : '-';

// Task rows
$tasks = $conn->query("SELECT * FROM tasks WHERE user_id='$user_id' ORDER BY task_id DESC");
$task_rows = '';
while($t = $tasks->fetch_assoc()){
    $cls = $t['status']=='Completed'?'completed':'';
    $action = $t['status']=='Pending'?'<a href="?complete='.$t['task_id'].'">✔</a>':'';
    $task_rows .= "<tr>
        <td class='$cls'>{$t['task_name']}</td>
        <td>{$t['deadline']}</td>
        <td>{$t['status']}</td>
        <td>$action</td>
    </tr>";
}

// Return JSON
echo json_encode([
    "total_tasks"=>$total_tasks,
    "completed_tasks"=>$completed_tasks,
    "pending_tasks"=>$pending_tasks,
    "total_sessions"=>$total_sessions,
    "weekly_total"=>$weekly_total,
    "most_productive"=>$most_productive,
    "task_rows"=>$task_rows
]);
?>