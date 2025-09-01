<?php
require_once "database.php";
require_once "students.php";

$database = new Database();
$db = $database->getConnection();
$student = new Student($db);

if ($_POST) {
    $student->firstname  = $_POST['firstname'];
    $student->middlename = $_POST['middlename'];
    $student->lastname   = $_POST['lastname'];
    $student->course     = $_POST['course'];
    $student->present    = 0;
    $student->absent     = 0;

    if ($student->create()) {
        header("Location: index.php");
    } else {
        echo "Error adding student.";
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
    <h2>Add Student</h2>
    <form method="post">
        Firstname: <input type="text" name="firstname"><br>
        Middlename: <input type="text" name="middlename"><br>
        Lastname: <input type="text" name="lastname"><br>
        Course: <input type="text" name="course"><br>
        <input type="submit" value="Save">
    </form>
</body>
</html>
