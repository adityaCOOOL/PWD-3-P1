<?php
include "koneksi.php";
session_start();

$pesan = "";

if (isset($_POST["daftar"])) {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $username_aman = mysqli_real_escape_string($conn, $username);
    $cek = mysqli_query(
        $conn,
        "SELECT id FROM users WHERE username = '$username_aman'"
    );

    if (mysqli_num_rows($cek) > 0) {
        $pesan = "Username sudah digunakan.";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO users (username, password) VALUES (?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ss", $username, $password_hash);
        mysqli_stmt_execute($stmt);

        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>

    <p><?php echo htmlspecialchars($pesan); ?></p>

    <form method="post">
        <p>Username: <input type="text" name="username" required></p>
        <p>Password: <input type="password" name="password" required></p>
        <button type="submit" name="daftar">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="login.php">Login</a></p>
</body>
</html>