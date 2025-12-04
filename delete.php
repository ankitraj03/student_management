<?php
require ('server.inc.php');
global $conn;

$id = $_GET['id']; 


$query_child = "DELETE FROM student_acedemic_details WHERE sad_student_id = $id";
mysqli_query($conn, $query_child);


$query_parent = "DELETE FROM student_details WHERE sd_student_id = $id";
mysqli_query($conn, $query_parent);

if (mysqli_affected_rows($conn) > 0) {
    echo "Student deleted successfully.";
    header("location:student-listing.php");
} else {
    echo "Error deleting student.";
}
?>
