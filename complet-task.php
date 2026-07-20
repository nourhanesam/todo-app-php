<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "includes/config.php";

$id = $_POST["task_id"];

$sql = "UPDATE tasks
        SET status='completed'
        WHERE id=:id
        AND user_id=:user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id"=>$id,
    ":user_id"=>$_SESSION["user_id"]
]);

header("Location: dashboard.php");
exit;