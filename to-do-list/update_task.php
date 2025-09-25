<?php
require_once "db/config.php";

if($_SERVER['REQUEST_METHOD']==='POST'){
    $task_id = $_POST['task_id'] ?? null;
    $is_done = $_POST['is_done'] ?? null;

    if($task_id !== null && $is_done !== null){
        $sql = "UPDATE tasks SET is_done = :is_done WHERE task_id = :task_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':is_done', $is_done, PDO::PARAM_INT);
        $stmt->bindParam(':task_id', $task_id, PDO::PARAM_INT);
        $stmt->execute();
        echo "Updated task $task_id to $is_done";
    } else {
        echo "Missing task_id or is_done";
    }
}
?>
