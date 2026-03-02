<?php
include("config/db.php");

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn, "UPDATE students 
                         SET name='$name', email='$email', course='$course'
                         WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Edit Student</h2>

    <form method="POST">
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>
        <input type="text" name="course" value="<?php echo $row['course']; ?>" required><br><br>
        <button type="submit" name="update" class="btn">Update Student</button>
    </form>
</div>

</body>
</html>