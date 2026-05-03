<?php
include "db.php";

/* INSERT */
if(isset($_POST['add']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$course=$_POST['course'];

mysqli_query($conn,"INSERT INTO students(name,email,course)
VALUES('$name','$email','$course')");
}

/* DELETE */
if(isset($_GET['delete']))
{
$id=$_GET['delete'];
mysqli_query($conn,"DELETE FROM students WHERE id=$id");
}

/* FETCH DATA FOR EDIT */
$edit=false;

if(isset($_GET['edit']))
{
$id=$_GET['edit'];
$edit=true;

$result=mysqli_query($conn,"SELECT * FROM students WHERE id=$id");
$row=mysqli_fetch_assoc($result);

$name=$row['name'];
$email=$row['email'];
$course=$row['course'];
}

/* UPDATE */
if(isset($_POST['update']))
{
$id=$_POST['id'];
$name=$_POST['name'];
$email=$_POST['email'];
$course=$_POST['course'];

mysqli_query($conn,"UPDATE students
SET name='$name',email='$email',course='$course'
WHERE id=$id");

$edit=false;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Student CRUD</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">Student Management System</h2>

<!-- FORM -->

<form method="POST" class="mb-4">

<?php if($edit==true){ ?>

<input type="hidden" name="id" value="<?php echo $id; ?>">

<?php } ?>

<input type="text" name="name"
value="<?php echo $edit?$name:''; ?>"
placeholder="Name"
class="form-control mb-2" required>

<input type="email" name="email"
value="<?php echo $edit?$email:''; ?>"
placeholder="Email"
class="form-control mb-2" required>

<select name="course" class="form-control mb-2" required>

<option value="">Select Course</option>

<option value="Web Technology"
<?php if(isset($course) && $course=="Web Technology") echo "selected"; ?>>
Web Technology
</option>

<option value="Database Management System"
<?php if(isset($course) && $course=="Database Management System") echo "selected"; ?>>
Database Management System
</option>

<option value="Operating System"
<?php if(isset($course) && $course=="Operating System") echo "selected"; ?>>
Operating System
</option>

<option value="Computer Networks"
<?php if(isset($course) && $course=="Computer Networks") echo "selected"; ?>>
Computer Networks
</option>

<option value="Artificial Intelligence"
<?php if(isset($course) && $course=="Artificial Intelligence") echo "selected"; ?>>
Artificial Intelligence
</option>

<option value="Data Structures"
<?php if(isset($course) && $course=="Data Structures") echo "selected"; ?>>
Data Structures
</option>

</select>

<?php if($edit==true){ ?>

<button name="update" class="btn btn-primary">Update Student</button>

<?php } else { ?>

<button name="add" class="btn btn-success">Add Student</button>

<?php } ?>

</form>

<!-- TABLE -->

<table class="table table-bordered table-striped">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Action</th>
</tr>

<?php

$result=mysqli_query($conn,"SELECT * FROM students");

while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['course']; ?></td>

<td>

<a href="?edit=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">Edit</a>

<a href="?delete=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this record?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>