<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Search Student</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Search Student</h2>

<form method="POST">

<input type="text" name="keyword"
placeholder="Enter Name or Reg No">

<input type="submit" name="search"
value="Search">

</form>

<?php

if(isset($_POST['search'])){

    $keyword=$_POST['keyword'];

    $result=$conn->query(
    "SELECT * FROM students
    WHERE fullname LIKE '%$keyword%'
    OR reg_no LIKE '%$keyword%'"
    );

    while($row=$result->fetch_assoc()){

        echo "<div class='card'>";
        echo "<p>".$row['fullname']."</p>";
        echo "<p>".$row['reg_no']."</p>";
        echo "</div>";
    }
}
?>

</div>

</body>
</html>