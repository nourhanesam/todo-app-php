<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "includes/config.php";

$userId = $_SESSION["user_id"];
$userName = $_SESSION["user_name"];

/* =======================
   Statistics
======================= */

// Total
$sql = "SELECT COUNT(*) FROM tasks WHERE user_id = :user_id";
$stmt = $conn->prepare($sql);
$stmt->execute([
    ":user_id" => $userId
]);
$totalTasks = $stmt->fetchColumn();

// Pending
$sql = "SELECT COUNT(*) FROM tasks
        WHERE user_id = :user_id
        AND status='pending'";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ":user_id" => $userId
]);
$pendingTasks = $stmt->fetchColumn();

// Completed
$sql = "SELECT COUNT(*) FROM tasks
        WHERE user_id = :user_id
        AND status='completed'";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ":user_id" => $userId
]);
$completedTasks = $stmt->fetchColumn();

/* =======================
   Search & Filter
======================= */

$search = trim($_GET["search"] ?? "");
$status = $_GET["status"] ?? "all";

if ($search == "" && $status == "all") {

    $sql = "SELECT * FROM tasks
            WHERE user_id = :user_id
            ORDER BY created_at DESC";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":user_id" => $userId
    ]);

} elseif ($search != "" && $status == "all") {

    $sql = "SELECT * FROM tasks
            WHERE user_id = :user_id
            AND (
                title LIKE :search
                OR description LIKE :search
            )
            ORDER BY created_at DESC";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":user_id" => $userId,
        ":search" => "%$search%"
    ]);

} elseif ($search == "" && $status != "all") {

    $sql = "SELECT * FROM tasks
            WHERE user_id = :user_id
            AND status = :status
            ORDER BY created_at DESC";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":user_id" => $userId,
        ":status" => $status
    ]);

} else {

    $sql = "SELECT * FROM tasks
            WHERE user_id = :user_id
            AND status = :status
            AND (
                title LIKE :search
                OR description LIKE :search
            )
            ORDER BY created_at DESC";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":user_id" => $userId,
        ":status" => $status,
        ":search" => "%$search%"
    ]);
}

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard</title>
<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

<h2>
Welcome,
<?php echo htmlspecialchars($userName); ?> 👋
</h2>

<!-- Search -->

<form method="GET">

<input
type="text"
name="search"
placeholder="Search..."
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit">Search</button>

<a href="dashboard.php" class="btn">
Reset
</a>

</form>

<!-- Filter -->

<div class="filters">

<a href="dashboard.php?status=all">All</a>

<a href="dashboard.php?status=pending">Pending</a>

<a href="dashboard.php?status=completed">Completed</a>

</div>

<!-- Statistics -->

<div class="stats">

<div class="card">
<h3>Total</h3>
<p><?php echo $totalTasks; ?></p>
</div>

<div class="card">
<h3>Pending</h3>
<p><?php echo $pendingTasks; ?></p>
</div>

<div class="card">
<h3>Completed</h3>
<p><?php echo $completedTasks; ?></p>
</div>

</div>

<div class="top-bar">

<a href="add-task.php" class="btn">
+ Add Task
</a>

</div>

<hr>

<?php if(count($tasks) > 0): ?>

<?php foreach($tasks as $task): ?>

<div class="task">

<h3>

<?php echo htmlspecialchars($task["title"]); ?>

</h3>

<p>

<?php echo htmlspecialchars($task["description"]); ?>

</p>

<span class="status <?php echo $task["status"]; ?>">

<?php echo ucfirst($task["status"]); ?>

</span>

<br><br>

<div class="actions">

<a
class="edit"
href="edit-task.php?id=<?php echo $task["id"]; ?>">
Edit
</a>

<a
class="delete"
onclick="return confirm('Are you sure you want to delete this task?')"
href="delete-task.php?id=<?php echo $task["id"]; ?>">
Delete
</a>

<form action="complet-task.php" method="POST">

<input
type="checkbox"
name="task_id"
value="<?php echo $task["id"]; ?>"
onchange="this.form.submit()"

<?php
if($task["status"] == "completed"){
    echo "checked disabled";
}
?>

>

</form>

</div>

</div>

<hr>

<?php endforeach; ?>

<?php else: ?>

<p>No Tasks Found.</p>

<?php endif; ?>

<br>

<a class="logout" href="logout.php">
Logout
</a>

</div>

</body>
</html>