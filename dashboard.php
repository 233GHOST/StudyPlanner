<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location:index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ADD TASK */
if(isset($_POST['add_task'])){
    $task = trim($_POST['task_name']);
    $deadline = $_POST['deadline'];
    $priority = $_POST['priority'];

    if($task != ""){
        $stmt = $conn->prepare("INSERT INTO tasks(user_id, task_name, deadline, priority, status) VALUES (?, ?, ?, ?, 'Pending')");
        $stmt->bind_param("isss",$user_id,$task,$deadline,$priority);
        $stmt->execute();
    }
}

/* COMPLETE TASK */
if(isset($_GET['complete'])){
    $id = (int)$_GET['complete'];
    $conn->query("UPDATE tasks SET status='Completed' WHERE task_id='$id' AND user_id='$user_id'");
}

/* FETCH TASKS */
$tasks = $conn->query("SELECT * FROM tasks WHERE user_id='$user_id' ORDER BY task_id DESC");

/* STATS */
$total = $conn->query("SELECT COUNT(*) c FROM tasks WHERE user_id='$user_id'")->fetch_assoc()['c'];
$completed = $conn->query("SELECT COUNT(*) c FROM tasks WHERE user_id='$user_id' AND status='Completed'")->fetch_assoc()['c'];
$pending = $total - $completed;
$progress = ($total>0) ? round(($completed/$total)*100) : 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Study Focus Planner</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#d95550,#c44540);
    color:white;
}

.navbar{
    display:flex;
    justify-content:space-between;
    padding:20px;
    background:rgba(0,0,0,0.2);
}

.container{
    max-width:1100px;
    margin:auto;
    padding:30px;
}

.grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
}

.card{
    background:white;
    color:#333;
    padding:20px;
    border-radius:15px;
}

.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
    margin-bottom:20px;
}

.stat{
    padding:15px;
    border-radius:12px;
    text-align:center;
    font-weight:bold;
}

#total{background:#ff5252}
#completed{background:#28a745}
#pending{background:#ff9800}
#sessions{background:#3f51b5}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:10px;
    border-bottom:1px solid #eee;
}

.completed{
    text-decoration:line-through;
    color:gray;
}

.timer{
    text-align:center;
}

#timerText{
    font-size:48px;
    font-weight:bold;
    margin:20px 0;
}

button{
    padding:10px 15px;
    border:none;
    border-radius:8px;
    background:#d95550;
    color:white;
    cursor:pointer;
    margin:5px;
}

button:hover{
    background:#b83f3b;
}
</style>
</head>

<body>

<div class="navbar">
<div>🍅 StudyPlanner</div>
</div>

<div class="container">

<div class="stats">
    <div class="stat" id="total">Total<br><?php echo $total ?></div>
    <div class="stat" id="completed">Completed<br><?php echo $completed ?></div>
    <div class="stat" id="pending">Pending<br><?php echo $pending ?></div>
    <div class="stat" id="sessions">Pomodoros<br><span id="sessionCount">0</span></div>
</div>

<div class="grid">

<div>

<div class="card">
<h3>Add Task</h3>
<form method="POST">
<input type="text" name="task_name" placeholder="Task name" required><br><br>
<input type="date" name="deadline" required><br><br>
<select name="priority">
    <option>High</option>
    <option selected>Medium</option>
    <option>Low</option>
</select><br><br>
<button name="add_task">Add Task</button>
</form>
</div>

<br>

<div class="card">
<h3>My Tasks</h3>
<table>
<tr>
<th>Task</th>
<th>Priority</th>
<th>Deadline</th>
<th>Status</th>
<th></th>
</tr>
<?php while($t=$tasks->fetch_assoc()): ?>
<tr>
<td class="<?php echo $t['status']=='Completed'?'completed':'';?>">
<?php echo htmlspecialchars($t['task_name']); ?>
</td>
<td><?php echo $t['priority']; ?></td>
<td><?php echo $t['deadline']; ?></td>
<td><?php echo $t['status']; ?></td>
<td>
<?php if($t['status']=="Pending"): ?>
<a href="?complete=<?php echo $t['task_id']; ?>">✔</a>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>

</div>

<div>

<div class="card timer">
<h3>Pomodoro Timer</h3>
<h1 id="timerText">25:00</h1>
<p id="sessionDisplay">Session 0/4</p>
<button onclick="startTimer()">Start</button>
<button onclick="pauseTimer()">Pause</button>
<button onclick="resetTimer()">Reset</button>
<p id="msg">Stay focused 💪</p>
</div>

<div class="card">
<h4>Overall Progress</h4>
<div style="background:#eee;height:8px;border-radius:10px;">
    <div style="background:#28a745;height:100%;width:<?php echo $progress ?>%"></div>
</div>
<p><?php echo $progress ?>% completed</p>
</div>

</div>
</div>
</div>

<script>
/* TIMER SETTINGS */
let focusTime = 1500; // 25 min
let breakTime = 300;  // 5 min
let totalSessions = 4;

let remaining = focusTime;
let interval = null;
let session = 0;
let focusLocked = false;

const timerText = document.getElementById("timerText");
const msg = document.getElementById("msg");
const sessionDisplay = document.getElementById("sessionDisplay");

function updateTimer(){
    let m = Math.floor(remaining/60);
    let s = remaining%60;
    timerText.innerText = m + ":" + (s<10?"0"+s:s);
}

function updateSessionDisplay(){
    sessionDisplay.innerText = `Session ${session}/${totalSessions}`;
}

/* FOCUS LOCK */
function lockComputer(){
    focusLocked = true;
    document.documentElement.requestFullscreen();
    document.addEventListener("contextmenu", e=>{
        if(focusLocked) e.preventDefault();
    });
    document.addEventListener("keydown", function(e){
        if(!focusLocked) return;
        if(
            (e.ctrlKey && (e.key==="t"||e.key==="w"||e.key==="n")) ||
            (e.altKey && e.key==="Tab")
        ){
            e.preventDefault();
            alert("Focus session active!");
        }
    });
    window.onbeforeunload=function(){
        if(focusLocked) return "Focus session active!";
    }
}

/* AUTO RETURN FULLSCREEN */
document.addEventListener("fullscreenchange", function(){
    if(focusLocked && !document.fullscreenElement){
        setTimeout(()=>{
            document.documentElement.requestFullscreen()
        },100);
        alert("Focus Mode Active!");
    }
});

function unlockComputer(){
    focusLocked=false;
    if(document.fullscreenElement){
        document.exitFullscreen();
    }
    window.onbeforeunload=null;
}

/* TIMER FUNCTIONS */
function startTimer(){
    if(interval) return;
    lockComputer();
    interval=setInterval(()=>{
        remaining--;
        updateTimer();
        if(remaining<=0){
            clearInterval(interval);
            interval=null;

            if(session < totalSessions){
                session++;
                updateSessionDisplay();
            }

            unlockComputer();
            msg.innerText="Break time ☕";
            remaining=breakTime;
            updateTimer();

            setTimeout(()=>{
                if(session < totalSessions){
                    msg.innerText="Back to Focus 💪";
                    remaining=focusTime;
                    startTimer();
                } else {
                    msg.innerText="All sessions completed 🎉";
                    session=0;
                    updateSessionDisplay();
                }
            }, breakTime*1000);
        }
    },1000);
}

function pauseTimer(){
    clearInterval(interval);
    interval=null;
}

function resetTimer(){
    clearInterval(interval);
    interval=null;
    remaining=focusTime;
    session=0;
    unlockComputer();
    updateTimer();
    updateSessionDisplay();
    msg.innerText="Stay focused 💪";
}

updateTimer();
updateSessionDisplay();
</script>

</body>
</html>