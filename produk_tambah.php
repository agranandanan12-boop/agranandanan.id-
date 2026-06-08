<?php
include "conn.php";

if(isset($_POST['simpan'])){

    $kode       = $_POST['kode'];
    $namaproduk = $_POST['namaproduk'];
    $ket        = $_POST['ket'];
    $harga      = $_POST['harga'];

    /* upload gambar */
    $namaFile =
    $_FILES['image']['name'];

    $tmp =
    $_FILES['image']['tmp_name'];

    $folder =
    "upload/" . $namaFile;

    move_uploaded_file(
        $tmp,
        $folder
    );

    /* simpan ke DB */
    $sql =
    "INSERT INTO produk
    (
        kode,
        namaproduk,
        ket,
        harga,
        image
    )
    VALUES
    (
        '$kode',
        '$namaproduk',
        '$ket',
        '$harga',
        '$folder'
    )";

    $jalan =
    mysqli_query(
        $valid,
        $sql
    );

    if($jalan){

        header(
        "Location: produk_tampil.php"
        );
        exit;

    }else{

        echo mysqli_error($valid);

    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Produk</title>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header text-white"
     style="background:#7B1113;">

    <h4 class="mb-0">
        Tambah Produk
    </h4>

</div>

<div class="card-body">

<form method="post"
      enctype="multipart/form-data">

<!-- kategori -->
<div class="mb-3">

<label>Kategori</label>

<select name="kode"
        class="form-control"
        required>

<option value="">
-- pilih kategori --
</option>

<?php

$sql =
"SELECT * FROM kategori";

$query =
mysqli_query(
$valid,
$sql
);

while(
$row =
mysqli_fetch_assoc($query)
){
?>

<option
value="<?= $row['kode']; ?>">

<?= $row['kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<!-- nama -->
<div class="mb-3">

<label>Nama Produk</label>

<input type="text"
       name="namaproduk"
       class="form-control"
       required>

</div>

<!-- ket -->
<div class="mb-3">

<label>Keterangan</label>

<textarea
name="ket"
class="form-control"
required></textarea>

</div>

<!-- harga -->
<div class="mb-3">

<label>Harga</label>

<input type="number"
       name="harga"
       class="form-control"
       required>

</div>

<!-- gambar -->
<div class="mb-3">

<label>Gambar Produk</label>

<input type="file"
       name="image"
       class="form-control"
       required>

</div>

<button
type="submit"
name="simpan"
class="btn btn-success w-100 mb-2">

Simpan

</button>

<a href="produk_tampil.php"
   class="btn btn-secondary w-100">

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