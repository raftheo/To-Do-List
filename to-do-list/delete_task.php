<?php
require_once "db/config.php";
if(isset($_GET['task_id'])){
    $task_id = $_GET['task_id'];
    $sqlDElete = "DELETE FROM tasks where task_id = :task_id";
$stmtDelete= $conn->prepare($sqlDElete);
$stmtDelete->bindParam(":task_id",$task_id);
$stmtDelete->execute();
header("Location:index.php");
exit;
}
