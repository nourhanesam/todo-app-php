<?php session_start();
require_once "includes/config.php";
$message="";
$messageType="";
if($_SERVER['REQUEST_METHOD']=='POST'){
        $email = trim($_POST["email"]);
    $password = $_POST["password"];
      if (empty($email) || empty($password)) {

        $message = "All fields are required.";
        $messageType = "error";

    }
    else{
           $sql = "SELECT * FROM users WHERE email = :email";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":email" => $email
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$user) {

            $message = "Email doesn't exist.";
            $messageType = "error";

        }
                elseif (!password_verify($password, $user["password"])) {

            $message = "Wrong password.";
            $messageType = "error";

        }
        else {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];

            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

<link rel="stylesheet" href="assets/style.css">
<style>.container form{
    display:flex;
    flex-direction:column;
    gap:18px;
}</style>
</head>

<body>

<div class="container">

<h2>Login</h2>

<?php if ($message): ?>

<div class="<?php echo $messageType; ?>">

<?php echo $message; ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="input-group">

<label>Email</label>

<input
type="email"
name="email"
placeholder="Enter your email"
required>

</div>

<div class="input-group">

<label>Password</label>

<input
type="password"
name="password"
placeholder="Enter your password"
required>

</div>

<button type="submit">

Login

</button>

</form>

<div class="links">

Don't have an account?

<br><br>

<a href="register.php">

Register

</a>

</div>

</div>

</body>

</html>