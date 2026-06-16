<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     
<?php

session_start();

include 'connect.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users

    WHERE username='$username'

    AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['username'] = $username;

        header("Location: dashboard.php");

    }
    else{

        echo "<div class='alert alert-danger'>
        Invalid Credentials
        </div>";

    }

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Login</h2>

<form method="POST">

<input
type="text"
name="username"
class="form-control"
placeholder="Username"
required>

<br>

<input
type="password"
name="password"
class="form-control"
placeholder="Password"
required>

<br>

<button
name="login"
class="btn btn-success">

Login

</button>

</form>

<br>

<a href="register.php">

</a>

</div>

</body>

</html>
</body>
</html>