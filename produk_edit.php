<?php
include "conn.php";

/* ambil id */
$no =
$_GET['id'];

/* ambil data lama */
$sql =
"SELECT *
 FROM produk
 WHERE no='$no'";

$query =
mysqli_query(
$valid,
$sql
);

$data =
mysqli_fetch_assoc(
$query
);

/* update */
if(isset($_POST['simpan'])){

    $kode =
    $_POST['kode'];

    $namaproduk =
    $_POST['namaproduk'];

    $ket =
    $_POST['ket'];

    $harga =
    $_POST['harga'];

    /* upload gambar baru */
    if(
        isset($_FILES['image'])
        &&
        $_FILES['image']['name'] != ""
    ){

        $namaFile =
        $_FILES['image']['name'];

        $tmp =
        $_FILES['image']['tmp_name'];

        $image =
        "upload/" .
        $namaFile;

        move_uploaded_file(
            $tmp,
            $image
        );

    }else{

        $image =
        $_POST['gambar_lama'];

    }

    /* update db */
    $update =
    "UPDATE produk
     SET
        kode='$kode',
        namaproduk='$namaproduk',
        ket='$ket',
        harga='$harga',
        image='$image'
     WHERE no='$no'
    ";

    if(
        mysqli_query(
        $valid,
        $update
        )
    ){

        echo "
        <script>

        alert('Produk berhasil diupdate');

        window.location=
        'produk_tampil.php';

        </script>
        ";

        exit;

    }else{

        die(
        mysqli_error($valid)
        );

    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Produk</title>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header text-white"
     style="background:#7B1113;">

    Edit Produk

</div>

<div class="card-body">

<form method="post"
      enctype="multipart/form-data">

<!-- kategori -->
<div class="mb-3">

<label>Kategori</label>

<select
name="kode"
class="form-control"
required>

<?php

$sqlKategori =
"SELECT * FROM kategori";

$queryKategori =
mysqli_query(
$valid,
$sqlKategori
);

while(
$row =
mysqli_fetch_assoc($queryKategori)
){
?>

<option
value="<?= $row['kode']; ?>"
<?= ($row['kode']==$data['kode']) ? 'selected' : ''; ?>>

<?= $row['kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<!-- nama -->
<div class="mb-3">

<label>Nama Produk</label>

<input
type="text"
name="namaproduk"
value="<?= $data['namaproduk']; ?>"
class="form-control"
required>

</div>

<!-- ket -->
<div class="mb-3">

<label>Keterangan</label>

<textarea
name="ket"
class="form-control"
rows="4"
required><?= $data['ket']; ?></textarea>

</div>

<!-- harga -->
<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
value="<?= $data['harga']; ?>"
class="form-control"
required>

</div>

<!-- gambar -->
<div class="mb-3">

<label>Gambar Saat Ini</label>

<br>

<img
src="<?= $data['image']; ?>"
width="180"
class="img-thumbnail">

</div>

<div class="mb-3">

<label>Upload Gambar Baru</label>

<input
type="file"
name="image"
class="form-control">

<input
type="hidden"
name="gambar_lama"
value="<?= $data['image']; ?>">

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

Simpan

</button>

<a href="produk_tampil.php"
   class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>

<?php
mysqli_close($valid);
?>