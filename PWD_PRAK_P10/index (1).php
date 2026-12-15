<?php
include "koneksi.php";
include "auth.php";
$query = mysqli_query($conn, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan</title>
</head>
<body>
    <h1>Daftar Buku</h1>
    <p>
    Login sebagai: <?php echo htmlspecialchars($_SESSION["username"]); ?> |
    <a href="logout.php">Logout</a>
    </p>

    <p><a href="tambah.php">Tambah Buku</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Judul</th>
            <th>Edisi</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($buku = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($buku["judul"]); ?></td>
                <td><?php echo htmlspecialchars($buku["edisi"]); ?></td>
                <td><?php echo $buku["stok"]; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $buku["id"]; ?>">Edit</a>
                    |
                    <a href="hapus.php?id=<?php echo $buku["id"]; ?>"
                       onclick="return confirm('Yakin ingin menghapus buku ini?')">
                        Hapus
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>