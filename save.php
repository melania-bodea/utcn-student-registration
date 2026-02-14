<?php
require '../../init.php';

$name = mysqli_real_escape_string($conn, $_POST['name']);
$surname = mysqli_real_escape_string($conn, $_POST['surname']);
$gender = $_POST['gender'];
$year = $_POST['year'];
$scholarship = isset($_POST['scholarship']) ? 1 : 0;

$sql = "INSERT INTO Students (Name, Surname, Gender, Year_of_study, Scholarship) 
        VALUES ('$name', '$surname', '$gender', '$year', '$scholarship')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Student added successfully!');</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>