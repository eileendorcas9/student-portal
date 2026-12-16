<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query(
"SELECT * FROM students WHERE id=$id"
);

$row = $result->fetch_assoc();

if(isset($_POST['update'])){

    $fullname = $_POST['fullname'];
    $department = $_POST['department'];
    $email = $_POST['email'];

    $conn->query(
    "UPDATE students
    SET fullname='$fullname',
        department='$department',
        email='$email'
    WHERE id=$id"
    );

    header("Location: view_students.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h1>Edit Student</h1>

<form method="POST">

<input type="text"
name="fullname"
value="<?php echo $row['fullname']; ?>"
required>

<input type="text"
name="department"
value="<?php echo $row['department']; ?>"
required>

<input type="email"
name="email"
value="<?php echo $row['email']; ?>"
required>

<button type="submit"
name="update"
class="dash-btn">
Update Student
</button>

</form>

</div>

</body>
</html>