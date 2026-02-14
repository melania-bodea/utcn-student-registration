<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Data</title>
</head>
<body>
    <?php 
    // Task 1: String Concatenation
    $name = $_POST["name"];
    $surname = $_POST["surname"];
    $fullName = $name . " " . $surname;
    echo "<b>Hello!</b><br>";
    echo "The student name is <strong>$fullName</strong>.<br>";

    // Task 2: Arrays and Control Structures
    $subjects = ["Databases", "Web Development", "Algorithms"];
    echo "<h3>Main Subjects:</h3><ul>";
    foreach ($subjects as $subject) {
        echo "<li>$subject</li>";
    }
    echo "</ul>";

    // Task 5: Insert into MySQL Database
    $conn = mysqli_connect("localhost", "root", "", "Exams");
    if (!$conn) die("Connection failed: " . mysqli_connect_error());

    $gender = $_POST["gender"];
    $dob = $_POST["year"] . "-" . $_POST["month"] . "-" . $_POST["day"];
    $study_years = $_POST["study_years"];
    $scholarship = isset($_POST["scholarship"]) ? 'y' : 'n';

    $sql = "INSERT INTO Students (Name, Surname, Gender, Date_of_Birth, Year_of_study, Scholarship)
            VALUES ('$name', '$surname', '$gender', '$dob', '$study_years', '$scholarship')";

    if (mysqli_query($conn, $sql)) {
        echo "<p>Data saved to database!</p>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);
    ?>
</body>
</html>