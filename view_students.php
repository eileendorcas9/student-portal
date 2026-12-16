<?php
include 'db.php';

$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h1>Student Records</h1>

<table>

<tr>
    <th>ID</th>
    <th>Reg No</th>
    <th>Name</th>
    <th>Department</th>
    <th>Email</th>
    <th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['reg_no']; ?></td>
    <td><?php echo $row['fullname']; ?></td>
    <td><?php echo $row['department']; ?></td>
    <td><?php echo $row['email']; ?></td>

    <td>
        <a class="edit-btn"
           href="edit_student.php?id=<?php echo $row['id']; ?>">
           Edit
        </a>

        <a class="delete-btn"
           href="delete_student.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Delete this student?');">
           Delete
        </a>
    </td>

</tr>

<?php } ?>

</table>

<br>

<div class="menu">
    <a href="dashboard.php">Dashboard</a>
</div>

</div>

</body>
</html>