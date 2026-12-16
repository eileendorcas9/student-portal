<?php
session_start();

if(!isset($_SESSION['student'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="dashboard-header">
        <h1>Student Portal Dashboard</h1>
        <p>Welcome back, <?php echo $_SESSION['student']; ?> 👋</p>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="icon">🎓</div>
            <h2>Students</h2>
            <p>Manage student records</p>
        </div>

        <div class="stat-card">
            <div class="icon">🔍</div>
            <h2>Search</h2>
            <p>Find student information</p>
        </div>

        <div class="stat-card">
            <div class="icon">📝</div>
            <h2>Register</h2>
            <p>Add new students</p>
        </div>

        <div class="stat-card">
            <div class="icon">🔐</div>
            <h2>Security</h2>
            <p>Protected access</p>
        </div>

    </div>

    <div class="quick-actions">

        <a href="add_student.php" class="dash-btn">
            ➕ Add Student
        </a>

        <a href="view_students.php" class="dash-btn">
            📋 View Students
        </a>

        <a href="search_student.php" class="dash-btn">
            🔎 Search Student
        </a>

        <a href="logout.php" class="dash-btn logout-btn">
            🚪 Logout
        </a>

    </div>

</div>

</body>
</html>