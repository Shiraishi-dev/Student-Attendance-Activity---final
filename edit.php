<?php
require_once "database.php";
require_once "students.php";

$database = new Database();
$db = $database->getConnection();
$student = new Student($db);

if (!isset($_GET['id'])) die("No student ID.");
$student->student_id = $_GET['id'];

if ($_POST) {
    $student->firstname  = $_POST['firstname'];
    $student->middlename = $_POST['middlename'];
    $student->lastname   = $_POST['lastname'];
    $student->course     = $_POST['course'];
    $student->present    = $_POST['present'];
    $student->absent     = $_POST['absent'];

    if ($student->update()) {
        header("Location: index.php");
    } else {
        echo "Error updating student.";
    }
}

$stmt = $db->prepare("SELECT * FROM student WHERE student_id=?");
$stmt->execute([$student->student_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    die("Student not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit info</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Edit Student</h2>
    <form method="post">
        Firstname: <input type="text" name="firstname" value="<?= $row['firstname'] ?>"><br>
        Middlename: <input type="text" name="middlename" value="<?= $row['middlename'] ?>"><br>
        Lastname: <input type="text" name="lastname" value="<?= $row['lastname'] ?>"><br>
        Course: <input type="text" name="course" value="<?= $row['course'] ?>"><br>
        Present: <input type="number" name="present" value="<?= $row['present'] ?>"><br>
        Absent: <input type="number" name="absent" value="<?= $row['absent'] ?>"><br>
        <input type="submit" value="Update">
    </form>
</body>
</html>
