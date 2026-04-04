<?php
include 'layout/header.php';
include '../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM motor WHERE id_motor=$id");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $file = $_FILES['gambar']['name'];
    $tmp  = $_FILES['gambar']['tmp_name'];

    if ($file != "") {

        move_uploaded_file($tmp, "../assets/img/".$file);

        mysqli_query($conn, "UPDATE motor SET
            nama_motor='$_POST[nama_motor]',
            merk='$_POST[merk]',
            tahun='$_POST[tahun]',
            plat_nomor='$_POST[plat]',
            harga_sewa='$_POST[harga]',
            status='$_POST[status]',
            gambar='$file'
            WHERE id_motor=$id");

    } else {

        mysqli_query($conn, "UPDATE motor SET
            nama_motor='$_POST[nama_motor]',
            merk='$_POST[merk]',
            tahun='$_POST[tahun]',
            plat_nomor='$_POST[plat]',
            harga_sewa='$_POST[harga]',
            status='$_POST[status]'
            WHERE id_motor=$id");
    }

    header("Location: motor.php");
}
?>

<h3>Edit Motor</h3>

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        Nama Motor
        <input type="text" name="nama_motor" value="<?= $d['nama_motor']; ?>" class="form-control">
    </div>

    <div class="mb-3">
        Merk
        <input type="text" name="merk" value="<?= $d['merk']; ?>" class="form-control">
    </div>

    <div class="mb-3">
        Tahun
        <input type="number" name="tahun" value="<?= $d['tahun']; ?>" class="form-control">
    </div>

    <div class="mb-3">
        Plat
        <input type="text" name="plat" value="<?= $d['plat_nomor']; ?>" class="form-control">
    </div>

    <div class="mb-3">
        Harga
        <input type="number" name="harga" value="<?= $d['harga_sewa']; ?>" class="form-control">
    </div>

    <div class="mb-3">
        Status
        <select name="status" class="form-control">
            <option value="tersedia">Tersedia</option>
            <option value="disewa">Disewa</option>
        </select>
    </div>

    <div class="mb-3">
        Gambar Baru (opsional)
        <input type="file" name="gambar" class="form-control">
    </div>

    <img src="../assets/img/<?= $d['gambar']; ?>" width="100">

    <br><br>

    <button name="update" class="btn btn-success">Update</button>
</form>

<?php include 'layout/footer.php'; ?>