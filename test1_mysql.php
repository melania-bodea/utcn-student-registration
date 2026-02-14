<?php
// Task 4: Display Students in HTML Table
$conn = mysqli_connect("localhost", "root", "", "Exams");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

$sql = "SELECT s.Name, s.Surname, g.Gr_name 
        FROM Students s 
        JOIN Groups g ON s.Group_Id = g.Gr_Id";
$result = mysqli_query($conn, $sql);

echo "<table border='1'>
        <tr><th>Name</th><th>Surname</th><th>Group</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['Name']}</td>
            <td>{$row['Surname']}</td>
            <td>{$row['Gr_name']}</td>
          </tr>";
}
echo "</table>";
mysqli_close($conn);
?>