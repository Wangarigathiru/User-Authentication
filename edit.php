<?php

include 'connect.php';

$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id=$id";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

?>


Step 2: Create Form

Notice the values are pre-filled.

<form method="POST">

<input
type="text"
name="name"
value="<?php echo $row['name']; ?>"
class="form-control"
>

<br>

<input
type="email"
name="email"
value="<?php echo $row['email']; ?>"
class="form-control"
>

<br>

<input
type="text"
name="course"
value="<?php echo $row['course']; ?>"
class="form-control"
>

<br>

<button
name="update"
class="btn btn-success">

Update Student

</button>

</form>



Step 3: Update Record

Place below the form:

<?php

if(isset($_POST['update'])){

$name = $_POST['name'];

$email = $_POST['email'];

$course = $_POST['course'];

$sql = "UPDATE students
SET

name='$name',
email='$email',
course='$course'

WHERE id=$id";

$result = mysqli_query($conn,$sql);

if($result){