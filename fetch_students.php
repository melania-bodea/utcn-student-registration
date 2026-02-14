<?php
header("Content-Type: application/json");
require 'init.php';

$query = "SELECT Student_Id, Name, Surname, Gender FROM Students";
$result = mysqli_query($conn, $query);

$students = [];
while ($row = mysqli_fetch_assoc($result)) {
    $students[] = $row;
}
echo json_encode($students);

mysqli_close($conn);
?>