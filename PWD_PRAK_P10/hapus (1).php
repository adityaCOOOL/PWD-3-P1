<?php
include "koneksi.php";
include "auth.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

mysqli_query($conn, "DELETE FROM buku WHERE id = $id");

header("Location: index.php");
exit;
?>