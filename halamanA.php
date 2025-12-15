<?php
session_start();
if ($_SESSION['level'] != 0) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            margin-top: 100px;
        }
    </style>
</head>
<body>

<h2>Ini Halaman Admin</h2>
<p>Selamat datang, <?php echo $_SESSION['username']; ?></p>

</body>
</html>