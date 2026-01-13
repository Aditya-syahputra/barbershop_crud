<?php
include '../config.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM tukang_pangkas WHERE id_tukang=$id");
header("Location: index.php");
?>
