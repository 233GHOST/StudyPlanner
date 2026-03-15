<?php
session_start();
include 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle adding a new task
if (isset($_POST['add_task'])) {
    $task_name = $_POST['task_name'];
    $deadline = $_POST['deadline'];
    $sql = "INSERT INTO tasks (user_id, task_name, deadline) VALUES ('$user_id', '$task_name', '$deadline')";
    $conn->query($sql);
}

// Handle marking task as completed
if (isset($_GET['complete'])) {
    $task_id = $_GET['complete'];
    $sql = "UPDATE tasks SET status='Completed' WHERE task_id='$task_id' AND user_id='$user_id'";
    $conn->query($sql);
}

// Fetch tasks
$sql = "SELECT * FROM tasks WHERE user_id='$user_id'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Tasks</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container { width: 80%; margin: auto; padding: 20px; }
        h2 { text-align: center; }
        form { margin-bottom: 20px; }
        input[type=text], input[type=date] { padding: 10px; width: 50%; margin-right: 10px; }
        button { padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;}
        button:hover { background: #218838; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: left; }
        .completed { text-decoration: line-through; color: gray; }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h2>My Tasks</h2>
    
    <form method="POST">
        <input type="text" name="task_name" placeholder="Task Name" required>
        <input type="date" name="deadline" required>
        <button type="submit" name="add_task">Add Task</button>
    </form>

    <table>
        <tr>
            <th>Task</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while($task = $result->fetch_assoc()): ?>
        <tr>
            <td class="<?php echo $task['status']=='Completed'?'completed':''; ?>"><?php echo $task['task_name']; ?></td>
            <td><?php echo $task['deadline']; ?></td>
            <td><?php echo $task['status']; ?></td>
            <td>
                <?php if($task['status']=='Pending'): ?>
                    <a href="?complete=<?php echo $task['task_id']; ?>">Mark Completed</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>