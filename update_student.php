<?php
// Task 6: Update Form
$conn = mysqli_connect("localhost", "root", "", "Exams");
$name = $_POST['student_name'];
$surname = $_POST['student_surname'];
$result = mysqli_query($conn, "SELECT * FROM Students WHERE Name='$name' AND Surname='$surname'");
$student = mysqli_fetch_assoc($result);
?>

<form action="save_update.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $student['Student_Id']; ?>">
    Name: <input type="text" name="name" value="<?php echo $student['Name']; ?>"><br>
    Surname: <input type="text" name="surname" value="<?php echo $student['Surname']; ?>"><br>
    Gender: <input type="text" name="gender" value="<?php echo $student['Gender']; ?>"><br>
    <input type="submit" value="Save Changes">
</form>
<?php mysqli_close($conn); ?>