<?php
include 'layout/header.php';
include '../config/koneksi.php';

if (isset($_POST['submit'])) {

    $nama = $_POST['nama_motor'];
    $merk = $_POST['merk'];
    $tahun = $_POST['tahun'];
    $plat = $_POST['plat'];
    $harga = $_POST['harga'];

    // ambil file
    $file = $_FILES['gambar']['name'];
    $tmp  = $_FILES['gambar']['tmp_name'];

    // validasi sederhana
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png'];

    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Format harus jpg/jpeg/png');</script>";
    } else {

        // pindahkan file ke folder
        move_uploaded_file($tmp, "../assets/img/".$file);

        // simpan ke database
        mysqli_query($conn, "INSERT INTO motor 
        (nama_motor, merk, tahun, plat_nomor, harga_sewa, gambar) 
        VALUES 
        ('$nama','$merk','$tahun','$plat','$harga','$file')");

        header("Location: motor.php");
    }
}
?>

<h3>Tambah Motor</h3>

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        Nama Motor
        <input type="text" name="nama_motor" class="form-control">
    </div>

    <div class="mb-3">
        Merk
        <input type="text" name="merk" class="form-control">
    </div>

    <div class="mb-3">
        Tahun
        <input type="number" name="tahun" class="form-control">
    </div>

    <div class="mb-3">
        Plat Nomor
        <input type="text" name="plat" class="form-control">
    </div>

    <div class="mb-3">
        Harga
        <input type="number" name="harga" class="form-control">
    </div>

    <div class="mb-3">
        Gambar
        <input type="file" name="gambar" class="form-control">
    </div>

    <button name="submit" class="btn btn-primary">Simpan</button>
</form>

<?php include 'layout/footer.php'; ?>