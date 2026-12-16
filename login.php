<?php
session_start();
include 'db.php';

$error = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query(
    "SELECT * FROM students WHERE email='$email'"
    );

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();

        if(password_verify($password,$row['password'])){

            $_SESSION['student'] = $row['fullname'];

            header("Location: dashboard.php");
            exit();
        }
    }

    $error = "Invalid Email or Password";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Login</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <div class="login-wrapper">

        <div class="login-info">

            <h1>Student Portal</h1>

            <p>
                Access student records, manage academic information,
                and interact securely with the University Student
                Information Management System.
            </p>

            <div class="login-features">

                <div class="feature-box">
                    🔐 Secure Authentication
                </div>

                <div class="feature-box">
                    🎓 Student Records
                </div>

                <div class="feature-box">
                    🔍 Smart Search
                </div>

                <div class="feature-box">
                    📊 Academic Management
                </div>

            </div>

        </div>

        <form method="POST">

            <h2 style="text-align:center;">
                Student Login
            </h2>

            <?php
            if($error != ""){
                echo "<p class='error'>$error</p>";
            }
            ?>

            <input
            type="email"
            name="email"
            placeholder="Enter Email Address"
            required>

            <input
            type="password"
            name="password"
            placeholder="Enter Password"
            required>

            <button
            type="submit"
            name="login"
            class="dash-btn">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>