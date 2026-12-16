<?php
include 'db.php';

if(isset($_POST['register'])){

    $reg_no=$_POST['reg_no'];
    $fullname=$_POST['fullname'];
    $gender=$_POST['gender'];
    $department=$_POST['department'];
    $email=$_POST['email'];
    $password=password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql="INSERT INTO students
    (reg_no,fullname,gender,department,email,password)
    VALUES
    ('$reg_no','$fullname','$gender','$department','$email','$password')";

    $conn->query($sql);

    echo "<p class='success'>Registration Successful!</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Student Registration</h2>

<form method="POST">

<input type="text" name="reg_no" placeholder="Registration Number" required>

<input type="text" name="fullname" placeholder="Full Name" required>

<select name="gender">
    <option>Male</option>
    <option>Female</option>
</select>

<input type="text" name="department" placeholder="Department" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<input type="submit" name="register" value="Register">

</form>

</div>

</body>
</html>