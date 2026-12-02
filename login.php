<?php
session_start();
include 'db.php';

$error = "";

if (isset($_POST['login'])) {
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = '$matric'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['matric'] = $row['matric'];
            $_SESSION['role'] = $row['role'];
            header("Location: users.php");
            exit();
        }
    }

    $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <form method="post" action="">
        Matric: <input type="text" name="matric" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" name="login" value="Login">
    </form>

    <br>
    <a href="register.php">Register</a> here if you have not.

    <?php
    if ($error != "") {
        echo "<p>$error</p>";
    }
    ?>
</body>
</html>