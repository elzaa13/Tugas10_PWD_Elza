<?php
session_start();
include 'koneksi.php';
include 'User.php';

$db = new Database();
$user = new User($db->conn);

$username = $_POST['username'];
$password = $_POST['password'];

$result = $user->login($username, $password);

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();

    $_SESSION['username'] = $data['username'];
    $_SESSION['level'] = $data['level'];

    if ($data['level'] == 0) {
        header("Location: halamanA.php");
    } else {
        header("Location: halamanB.php");
    }
} else {
    echo "Login gagal";
}
?>