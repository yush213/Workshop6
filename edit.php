<?php
include "db.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// fetch data
$result = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}
$row = mysqli_fetch_assoc($result);

// update data
if (isset($_POST['update'])) {
    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);

    $res = mysqli_query(
        $conn,
        "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id"
    );

    if (!$res) {
        die('Update failed: ' . mysqli_error($conn));
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="post">
    Name:<br>
    <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

    Email:<br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

    Course:<br>
    <input type="text" name="course" value="<?php echo $row['course']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
