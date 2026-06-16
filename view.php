<?php

include 'connect.php';

$sql = "SELECT * FROM students";

$result = mysqli_query($conn, $sql);

?>

1. Now create a Bootstrap table:

<!DOCTYPE html>
<html>
<head>

<title>Students</title>

<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Student List</h2>

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>id</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

1. Now display data using:

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['course']; ?></td>
<a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
        Edit
    </a>
    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
        Delete
    </a>
<td>
    </tr>
<?php
}
 ?>
 </tbody>   
</td>