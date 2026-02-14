<?php
// Task 6: Save Updates
$conn = mysqli_connect("localhost", "root", "", "Exams");
$id = $_POST['id'];
$name = $_POST['name'];
$surname = $_POST['surname'];
$gender = $_POST['gender'];

$sql = "UPDATE Students SET Name='$name', Surname='$surname', Gender='$gender' WHERE Student_Id=$id";
if (mysqli_query($conn, $sql)) {
    echo "Student updated successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);
?>