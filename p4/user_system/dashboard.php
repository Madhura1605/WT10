<?php
session_start();

if(!isset($_SESSION['user']))
{
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body class="text-center mt-5">

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<a href="logout.php" class="btn btn-danger mt-3">
Logout
</a>

</body>
</html>