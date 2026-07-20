<?php
require_once "includes/config.php";
$message="";
$messageType="";
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=$_POST['name'];
     $email=$_POST['email'];
      $password=$_POST['password'];
  if(empty($name)| empty($email) |empty($password)){
    
        $message = "All fields are required.";
        $messageType = "error";
  }elseif(strlen($password)<8){
      $message = "Password must be at least 8 characters.";
        $messageType = "error";
  }elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
            $message = "Invalid email.";
        $messageType = "error";

  }else{
    $sql='SELECT * FROM users WHERE email=:email';
   $stmt=$conn->prepare($sql);
    $stmt->execute([
        ":email"=>$email
    ]);
    $user=$stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {

            $message = "Email already exists.";
            $messageType = "error";

        } else{
              $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
              $sql="INSERT INTO users(name,email,password) VALUES(:name, :email, :password)";
              $stmt=$conn->prepare($sql);
              $stmt->execute([
                ":name"=>$name,
                ":email"=>$email,
                ":password"=>$hashedPassword
              ]);
                header("Location: login.php");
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

<title>Register</title>

<link rel="stylesheet" href="assets/style.css">
<style>.container form{
    display:flex;
    flex-direction:column;
    gap:18px;
}</style>
</head>

<body>

<div class="container">

<h2>Create Account</h2>

<?php if($message): ?>

<div class="<?php echo $messageType; ?>">

<?php echo $message; ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="input-group">

<label>Name</label>

<input
type="text"
name="name"
placeholder="Enter your name"
required>

</div>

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

Register

</button>

</form>

<div class="links">

Already have an account?

<br><br>

<a href="login.php">

Login

</a>

</div>

</div>

</body>

</html>