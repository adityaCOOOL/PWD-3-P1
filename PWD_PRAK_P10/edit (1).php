<?php
include "koneksi.php";
include "auth.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$query = mysqli_query($conn, "SELECT * FROM buku WHERE id = $id");
$buku = mysqli_fetch_assoc($query);

if (!$buku) {
    die("Data buku tidak ditemukan.");
}

if (isset($_POST["update"])) {
    $judul = mysqli_real_escape_string($conn, $_POST["judul"]);
    $edisi = mysqli_real_escape_string($conn, $_POST["edisi"]);
    $stok = (int) $_POST["stok"];

    $query = "UPDATE buku
              SET judul = '$judul', edisi = '$edisi', stok = $stok
              WHERE id = $id";

    mysqli_query($conn, $query);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
</head>
<body>
    <h1>Edit Buku</h1>

    <form method="post">
        <p>
            Judul:
            <input type="text" name="judul"
                   value="<?php echo htmlspecialchars($buku["judul"]); ?>" required>
        </p>
        <p>
            Edisi:
            <input type="text" name="edisi"
                   value="<?php echo htmlspecialchars($buku["edisi"]); ?>" required>
        </p>
        <p>
            Stok:
            <input type="number" name="stok" min="0"
                   value="<?php echo $buku["stok"]; ?>" required>
        </p>
        <button type="submit" name="update">Update</button>
    </form>

    <p><a href="index.php">Kembali</a></p>
</body>
</html>