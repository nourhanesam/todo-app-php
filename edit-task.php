<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "includes/config.php";

$id = $_GET["id"] ?? 0;

$sql = "SELECT * FROM tasks
        WHERE id = :id
        AND user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id" => $id,
    ":user_id" => $_SESSION["user_id"]
]);

$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die("Task Not Found");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);

    if (empty($title)) {

        $message = "Title is required.";

    } else {

        $sql = "UPDATE tasks
                SET title = :title,
                    description = :description
                WHERE id = :id
                AND user_id = :user_id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":title" => $title,
            ":description" => $description,
            ":id" => $id,
            ":user_id" => $_SESSION["user_id"]
        ]);

        header("Location: dashboard.php");
        exit;
    }
}
?>
<form method="POST">

<label>Title</label>

<input
type="text"
name="title"
value="<?php echo htmlspecialchars($task["title"]); ?>"
required>

<br><br>

<label>Description</label>

<textarea
name="description"><?php echo htmlspecialchars($task["description"]); ?></textarea>

<br><br>

<button>

Update Task

</button>

</form>