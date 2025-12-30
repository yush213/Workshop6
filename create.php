<?php
include "db.php";

$name = $email = $course = "";
$error = [];

function columnExists($conn, $table, $column) {
    $res = mysqli_query($conn, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    if (!$res) return false;
    return mysqli_num_rows($res) > 0;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $course = trim($_POST['course']);

    // Name validation
    if (empty($name)) {
        $error['name'] = "Name is required";
    } elseif (!preg_match('/^[A-Za-z ]+$/', $name)) {
        $error['name'] = "Name should contain only letters";
    }

    // Email validation
    if (empty($email)) {
        $error['email'] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error['email'] = "Email format is incorrect";
    }

    // Course validation
    if (empty($course)) {
        $error['course'] = "Course is required";
    }

    // Insert into database if no validation errors
    if (empty($error)) {
        // Ensure the `course` column exists; try to add it if missing
        if (!columnExists($conn, 'students', 'course')) {
            $alter = mysqli_query($conn, "ALTER TABLE students ADD COLUMN course VARCHAR(255) NOT NULL DEFAULT ''");
            if (!$alter) {
                $error['db'] = 'Database missing `course` column and auto-add failed: ' . mysqli_error($conn);
            }
        }

        if (empty($error)) {
            $name_esc = mysqli_real_escape_string($conn, $name);
            $email_esc = mysqli_real_escape_string($conn, $email);
            $course_esc = mysqli_real_escape_string($conn, $course);

            $res = mysqli_query(
                $conn,
                "INSERT INTO students (name, email, course) VALUES ('$name_esc', '$email_esc', '$course_esc')"
            );

            if (!$res) {
                $error['db'] = 'Insert failed: ' . mysqli_error($conn);
            } else {
                header("Location: index.php");
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<h2>Add Student</h2>

<form method="POST">

    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $name; ?>"><br>
    <div><?php echo $error['name'] ?? ""; ?></div><br>

    <label>Email:</label><br>
    <input type="text" name="email" value="<?php echo $email; ?>"><br>
    <div><?php echo $error['email'] ?? ""; ?></div><br>

    <label>Course:</label><br>
    <input type="text" name="course" value="<?php echo $course; ?>"><br>
    <div><?php echo $error['course'] ?? ""; ?></div><br>

    <div style="color:red"><?php echo $error['db'] ?? ""; ?></div>

    <button type="submit">Submit</button>

</form>

</body>
</html>
