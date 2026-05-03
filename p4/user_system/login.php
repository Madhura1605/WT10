<?php
session_start();

if(isset($_POST['login']))
{

$email=$_POST['email'];
$password=$_POST['password'];

if(isset($_COOKIE['email']) && isset($_COOKIE['password']))
{

if($email==$_COOKIE['email'] && $password==$_COOKIE['password'])
{

$_SESSION['user']=$email;

header("Location: dashboard.php");
exit();

}
else
{
$error="Invalid Credentials";
}

}
else
{
$error="Please register first";
}

}
?>

<!DOCTYPE html>
<html>

<head>

<title>User Login</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#11998e,#38ef7d);
}

.card{
width:400px;
border-radius:15px;
}

</style>

</head>

<body>

<div class="card shadow p-4">

<h3 class="text-center mb-4">User Login</h3>

<?php
if(isset($error))
echo "<div class='alert alert-danger'>$error</div>";
?>

<form method="POST">

<input type="email" name="email"
class="form-control mb-3"
placeholder="Email" required>

<input type="password" name="password"
class="form-control mb-3"
placeholder="Password" required>

<button class="btn btn-primary w-100"
name="login">
Login
</button>

</form>
<div class="text-center mt-3">

New user?  
<a href="register.php">Register</a>

</div>
</div>

</body>
</html>