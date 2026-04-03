<?php
include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM motor WHERE id_motor=$id");

header("Location: motor.php");
?>