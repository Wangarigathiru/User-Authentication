<?php

session_start();

if(!isset($_SESSION['username'])){

    header("Location: login.php");

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h1>Dashboard</h1>

<hr>

<h3>

Welcome

<?php

echo $_SESSION['username'];

?>

</h3>

<br>

<a href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</body>

</html>