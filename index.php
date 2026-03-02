<?php
include("config/db.php");
$result = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Student Management System</h2>

    <a href="add.php" class="btn">+ Add Student</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['course']; ?></td>
            <td>
                
             <a href="edit.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
             <a href="delete.php?id=<?php echo $row['id']; ?>" class="delete-btn">Delete</a>
           </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>