<?php
include "conn.php";

if(isset($_POST['simpan'])){

    $kode =
    $_POST['kode'];

    $kategori =
    $_POST['kategori'];

    /* cek duplikat */
    $cek =
    mysqli_query($valid,
    "SELECT * FROM kategori
     WHERE kode='$kode'
     OR kategori='$kategori'");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
        alert('Kode atau kategori sudah ada!');
        window.location='kategori_tambah.php';
        </script>
        ";

        exit;
    }

    $sql =
    "INSERT INTO kategori
    (kode, kategori)
    VALUES
    ('$kode', '$kategori')";

    $query =
    mysqli_query($valid,$sql);

    if($query){

        header("Location: kategori_tampil.php");
        exit;

    }else{

        echo mysqli_error($valid);

    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Kategori</title>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header text-white"
     style="background:#7B1113;">

    <h4 class="mb-0">Tambah Kategori</h4>

</div>

<div class="card-body">

<form method="post">

<div class="mb-3">

<label>Kode Kategori</label>

<input type="text"
       name="kode"
       class="form-control"
       placeholder="Contoh: k01"
       required>

</div>

<div class="mb-3">

<label>Nama Kategori</label>

<input type="text"
       name="kategori"
       class="form-control"
       required>

</div>

<button type="submit"
        name="simpan"
        class="btn btn-success w-100 mb-2">

    Simpan

</button>

<a href="kategori_tampil.php"
   class="btn btn-secondary w-100">

    Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>

<?php mysqli_close($valid); ?>