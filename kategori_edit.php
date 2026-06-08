<?php
include "conn.php";

$id =
$_GET['id'];

$sql =
"SELECT *
 FROM kategori
 WHERE no='$id'";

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
if(
isset($_POST['simpan'])
){

    $kode =
    $_POST['kode'];

    $kategori =
    $_POST['kategori'];

    $update =
    "UPDATE kategori
     SET
     kode='$kode',
     kategori='$kategori'
     WHERE no='$id'";

    if(
    mysqli_query(
        $valid,
        $update
    )
    ){

        header(
        "Location: kategori_tampil.php"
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

<title>Edit Kategori</title>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header text-white"
     style="background:#7B1113;">

    <h4>Edit Kategori</h4>

</div>

<div class="card-body">

<form method="post">

<div class="mb-3">

<label>Kode</label>

<input
type="text"
name="kode"
class="form-control"
value="<?= $data['kode']; ?>"
required>

</div>

<div class="mb-3">

<label>Nama Kategori</label>

<input
type="text"
name="kategori"
class="form-control"
value="<?= $data['kategori']; ?>"
required>

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

    Simpan

</button>

<a
href="kategori_tampil.php"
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