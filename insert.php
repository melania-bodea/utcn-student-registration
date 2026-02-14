<?php require '../../init.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <style>
        table { margin: 20px; border-collapse: collapse; }
        td { padding: 8px; border: 1px solid #ddd; }
        input[type="submit"], input[type="reset"] { 
            margin: 10px; padding: 8px 15px; 
        }
    </style>
</head>
<body>
    <h2>Insert Data About Students</h2>
    <form action="save.php" method="POST">
        <table>
            <tr><td>Name:</td><td><input type="text" name="name" required></td></tr>
            <tr><td>Surname:</td><td><input type="text" name="surname" required></td></tr>
            <tr>
                <td>Gender:</td>
                <td>
                    <select name="gender" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Year of study:</td>
                <td>
                    <input type="radio" name="year" value="1-3" checked> 1-3
                    <input type="radio" name="year" value="4-5"> 4-5
                </td>
            </tr>
            <tr>
                <td>Scholarship:</td>
                <td><input type="checkbox" name="scholarship" value="1"></td>
            </tr>
        </table>
        <input type="submit" value="Submit This Form">
        <input type="reset" value="Clear Form">
    </form>
</body>
</html>