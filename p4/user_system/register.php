<?php

if(isset($_POST['register']) || isset($_GET['register']))
{

$email = $_POST['email'] ?? $_GET['email'];
$password = $_POST['password'] ?? $_GET['password'];

if(!filter_var($email,FILTER_VALIDATE_EMAIL))
{
$error="Invalid Email Format";
}
else
{

setcookie("email",$email,time()+3600,"/");
setcookie("password",$password,time()+3600,"/");

header("Location: login.php");
exit();

}

}

?>

<!DOCTYPE html>
<html>

<head>

<title>User Registration</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#667eea,#764ba2);
}

.card{
width:400px;
border-radius:15px;
}

</style>

</head>

<body>

<div class="card shadow p-4">

<h3 class="text-center mb-4">Create Account</h3>

<?php
if(isset($error))
echo "<div class='alert alert-danger'>$error</div>";
?>

<form method="POST" id="regForm">

<input type="text" name="username"
class="form-control mb-3"
placeholder="Username" required>

<input type="email" name="email"
class="form-control mb-3"
placeholder="Email Address" required>

<input type="password" name="password"
class="form-control mb-3"
placeholder="Password" required>

<button class="btn btn-success w-100"
name="register">
Register (POST)
</button>

</form>

<hr>

<form method="GET">

<input type="text" name="username"
class="form-control mb-3"
placeholder="Username" required>

<input type="email" name="email"
class="form-control mb-2"
placeholder="Email">

<input type="password" name="password"
class="form-control mb-3"
placeholder="Password">

<button class="btn btn-primary w-100"
name="register">
Register (GET)
</button>

</form>

<div class="text-center mt-3">
<a href="login.php">Already registered? Login</a>
</div>

</div>

<script>

$("#regForm").submit(function(){

let email=$("input[name=email]").val();

let pattern=/^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

if(!pattern.test(email))
{
alert("Enter valid email");
return false;
}

});

<div class="text-center mt-3">

Already registered?

<a href="login.php">Login</a>

</div>

</div>

<script>

$("#regForm").submit(function(){

let email=$("input[name=email]").val();

let pattern=/^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

if(!pattern.test(email))
{
alert("Enter valid email");
return false;
}

});


</script>

</body>
</html>