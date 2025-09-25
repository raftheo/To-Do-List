

<?php 
require_once "db/config.php"; 
session_start();


if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $task_name = $_POST['task_name'];
    $reminder_date = $_POST['reminder_date'];

    $sql = "INSERT INTO tasks(task_name,reminder_date) VALUES (:task_name, :reminder_date)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":task_name", $task_name);
    $stmt->bindParam(":reminder_date", $reminder_date);
    $stmt->execute();

    
    header("Location: index.php");
    exit;
}


$sqlView = "SELECT * FROM tasks ORDER BY created_at DESC";
$stmtView = $conn->prepare($sqlView);
$stmtView->execute();
$tasks = $stmtView->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task List</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

    <h2>Tasks</h2>
    <!-- <h2>Add Task</h2> -->
    <form action="" method="POST">
       <div class="form-class">
            <input type="text" placeholder="Task" name="task_name" required>
       </div>
       <div class="form-class">
            <input type="date" placeholder="Reminder Date" name="reminder_date" required>
       </div>
       <button type="submit">Submit</button>
    </form>

   </div>
   <div class="table">

    <table>
        <tr>
            <th>Task</th>
            <th>Date</th>
            <th>Reminder Date</th>
            <th>Action</th>
        </tr>
        <?php foreach ($tasks as $task) : ?>
        <tr>
            <tr class="<?php echo $task['is_done'] ? 'done' : ''; ?>">
            <td><?php echo htmlspecialchars($task['task_name']); ?></td>
            <td><?php echo htmlspecialchars($task['created_at']); ?></td>
            <td><?php echo htmlspecialchars($task['reminder_date']); ?></td>
            <td>
            <a class="delete" href="delete_task.php?task_id=<?php echo $task['task_id']; ?>"><img src="./assets/del.svg" alt="delete"></a>
           
            <input type="checkbox" class="task-done" data-id="<?php echo $task['task_id']; ?>" <?php echo $task['is_done'] ? 'checked' : ''; ?>>

        </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<script>
document.querySelectorAll('.task-done').forEach(cb => {
    cb.addEventListener('change', function(){
        const taskId = this.dataset.id;
        const isDone = this.checked ? 1 : 0;
        const row = this.closest('tr');

      
        if(isDone) row.classList.add('done');
        else row.classList.remove('done');

        
        fetch('update_task.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: 'task_id='+taskId+'&is_done='+isDone
        }).then(res => res.text()).then(console.log);
    });
});
</script>

</body>
</html>
