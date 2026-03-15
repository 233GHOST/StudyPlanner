<?php
session_start();
include 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$user_id = $_SESSION['user_id'];

// Handle logging completed session
if (isset($_POST['log_session'])) {
    $task_id = $_POST['task_id'];
    $duration = $_POST['duration']; // in minutes
    $date = date("Y-m-d");
    $sql = "INSERT INTO study_sessions (user_id, task_id, duration, session_date) VALUES ('$user_id','$task_id','$duration','$date')";
    $conn->query($sql);
    $message = "Pomodoro session logged!";
}

// Fetch user's tasks
$sql = "SELECT * FROM tasks WHERE user_id='$user_id'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pomodoro Timer</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container { width: 50%; margin: auto; padding: 20px; background: #fff; border-radius: 10px; margin-top: 50px;}
        h2 { text-align: center; }
        select, button { padding: 10px; margin: 10px 0; width: 100%; border-radius: 5px; }
        #timer { font-size: 48px; text-align: center; margin: 20px 0; }
        .success { color: green; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <h2>Pomodoro Timer</h2>
    <?php if(isset($message)) echo "<p class='success'>$message</p>"; ?>

    <form method="POST">
        <label>Select Task:</label>
        <select name="task_id" required>
            <?php while($task = $result->fetch_assoc()): ?>
                <option value="<?php echo $task['task_id']; ?>"><?php echo $task['task_name']; ?> (<?php echo $task['status']; ?>)</option>
            <?php endwhile; ?>
        </select>

        <button type="button" onclick="startTimer()">Start 25-Minute Pomodoro</button>
        <div id="timer">25:00</div>
        <input type="hidden" name="duration" id="duration" value="25">
        <button type="submit" name="log_session">Log Completed Session</button>
    </form>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</div>

<script>
let time = 1500; // 25 minutes
let timerInterval;

function startTimer() {
    clearInterval(timerInterval);
    timerInterval = setInterval(function() {
        let minutes = Math.floor(time / 60);
        let seconds = time % 60;

        document.getElementById("timer").innerHTML =
            minutes + ":" + (seconds < 10 ? "0" : "") + seconds;

        time--;

        if (time < 0) {
            clearInterval(timerInterval);
            alert("Pomodoro Session Complete!");
        }
    }, 1000);
}
</script>
</body>
</html>