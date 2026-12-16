<?php
include 'db.php';

$message = "";

if(isset($_POST['add_student'])){

    $reg_no = $_POST['reg_no'];
    $fullname = $_POST['fullname'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO students
    (reg_no, fullname, gender, department, email, password)
    VALUES
    ('$reg_no', '$fullname', '$gender', '$department', '$email', '$password')";

    if($conn->query($sql)){
        $message = "✅ Student Added Successfully!";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="dashboard-header">
        <h1>Add New Student</h1>
        <p>Register a student into the portal</p>
    </div>

    <?php if($message != ""){ ?>
        <div class="card">
            <p class="success"><?php echo $message; ?></p>
        </div>
    <?php } ?>

    <form method="POST">

        <input
        type="text"
        name="reg_no"
        placeholder="Registration Number"
        required>

        <input
        type="text"
        name="fullname"
        placeholder="Full Name"
        required>

        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
        </select>

        <input
        type="text"
        name="department"
        placeholder="Department"
        required>

        <input
        type="email"
        name="email"
        placeholder="Email Address"
        required>

        <input
        type="password"
        name="password"
        placeholder="Password"
        required>

        <button type="submit" name="add_student" class="dash-btn">
            ➕ Add Student
        </button>

    </form>

    <br>

    <div class="quick-actions">

        <a href="dashboard.php" class="dash-btn">
            🏠 Dashboard
        </a>

        <a href="view_students.php" class="dash-btn">
            📋 View Students
        </a>

    </div>

</div>

</body>
</html>