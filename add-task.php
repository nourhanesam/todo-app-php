<?PHP 
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "includes/config.php";

$message = "";
$messageType = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);

    if (empty($title)) {

        $message = "Title is required.";
        $messageType = "error";

    }
    else{
           $sql = "INSERT INTO tasks
                (title, description, user_id)
                VALUES
                (:title, :description, :user_id)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":title" => $title,
            ":description" => $description,
            ":user_id" => $_SESSION["user_id"]
        ]);

        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Task</title>

<link rel="stylesheet" href="assets/style.css">

</head>
<style>.add-container{
    width:700px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
}

.add-container h2{
    margin-bottom:20px;
    color:#333;
}

.add-container label{
    display:block;
    margin-top:20px;
    margin-bottom:8px;
    font-weight:bold;
}

.add-container input,
.add-container textarea{
    width:100%;
    padding:14px 16px;
    border:2px solid #e5e7eb;
    border-radius:10px;
    font-size:16px;
    background:#f9fafb;
    transition:all .3s;
    outline:none;
}
 form{
    display:flex;
    flex-direction:column;
    gap:18px;
}
.add-container input:focus,
.add-container textarea:focus{
    border-color:#007bff;
}

.add-container textarea{
    resize:vertical;
}

.add-btn{
    width:100%;
    margin-top:20px;
    padding:14px;
    border:none;
    border-radius:8px;
    background:#007bff;
    color:#fff;
    font-size:16px;
    cursor:pointer;
}

.add-btn:hover{
    background:#0056b3;
}

.back-btn{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    color:#007bff;
    font-weight:bold;
}</style>
<body>
<div class="add-container">

    <h2>Add New Task</h2>
<?php if($message): ?>

<div class="<?php echo $messageType; ?>">
    <?php echo $message; ?>
</div>

<?php endif; ?>
    <form method="POST">

        <label>Title</label>

        <input
            type="text"
            name="title"
            placeholder="Enter task title"
            required
        >

        <label>Description</label>

        <textarea
            name="description"
            rows="5"
            placeholder="Enter task description"
        ></textarea>

        <button type="submit" class="add-btn">
            Add Task
        </button>

    </form>

    <br>

    <a href="dashboard.php" class="back-btn">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>