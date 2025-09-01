<?php
require_once "database.php";

if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = (int) $_GET['id'];
    $type = $_GET['type'];

    // only allow "present" or "absent"
    if ($type === "present" || $type === "absent") {
        $database = new Database();
        $db = $database->getConnection();

        $sql = "UPDATE student SET $type = COALESCE($type, 0) + 1 WHERE student_id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
    }
}

// redirect back to main page
header("Location: index.php");
exit;
?>
