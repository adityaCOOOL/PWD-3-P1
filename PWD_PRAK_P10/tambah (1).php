<?php
include "koneksi.php";
include "auth.php";

if (isset($_POST["simpan"])) {
    $judul = mysqli_real_escape_string($conn, $_POST["judul"]);
    $edisi = mysqli_real_escape_string($conn, $_POST["edisi"]);
    $stok = (int) $_POST["stok"];

    $query = "INSERT INTO buku (judul, edisi, stok)
              VALUES ('$judul', '$edisi', $stok)";

    mysqli_query($conn, $query);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
</head>
<body>
    <h1>Tambah Buku</h1>

    <form method="post">
        <p>Judul: <input type="text" name="judul" required></p>
        <p>Edisi: <input type="text" name="edisi" required></p>
        <p>Stok: <input type="number" name="stok" min="0" required></p>
        <button type="submit" name="simpan">Simpan</button>
    </form>

    <p><a href="index.php">Kembali</a></p>
</body>
</html>