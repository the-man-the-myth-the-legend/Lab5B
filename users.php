<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
</head>
<body>
    <table border="1" cellpadding="5">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th colspan="2">Action</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['matric'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['role'] . "</td>";
            echo "<td><a href='update.php?matric=" . $row['matric'] . "'>Update</a></td>";
            echo "<td><a href='delete.php?matric=" . $row['matric'] . "'>Delete</a></td>";
            echo "</tr>";
        }
        ?>
    </table>

    <br>
    <a href="logout.php">Logout</a>
</body>
</html>