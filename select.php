<?php
// Task 6: Select Student
$conn = mysqli_connect("localhost", "root", "", "Exams");
$result = mysqli_query($conn, "SELECT Name, Surname FROM Students");
?>

<form action="update_student.php" method="POST">
    <select name="student_name">
        <?php while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='{$row['Name']}'>{$row['Name']}</option>";
        } ?>
    </select>
    <select name="student_surname">
        <?php mysqli_data_seek($result, 0);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='{$row['Surname']}'>{$row['Surname']}</option>";
        } ?>
    </select>
    <input type="submit" value="Edit Student">
</form>
<?php mysqli_close($conn); ?>