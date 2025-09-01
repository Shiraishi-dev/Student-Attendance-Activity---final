<?php
require_once "database.php";
require_once "students.php";

$database = new Database();
$db = $database->getConnection();
$student = new Student($db);

if (isset($_GET['id'])) {
    $student->student_id = $_GET['id'];
    if ($student->delete()) {
        header("Location: index.php");
    } else {
        echo "Error deleting student.";
    }
}
?>
