<?php
include "conn.php";

/* ambil id */
$no =
$_GET['id'];

/* ambil data lama */
$sql =
"SELECT *
 FROM carousel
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

/* simpan update */
if(isset($_POST['simpan'])){

    $title =
    $_POST['title'];

    $caption =
    $_POST['caption'];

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

        /* pakai gambar lama */
        $image =
        $_POST['gambar_lama'];

    }

    /* update */
    $update =
    "UPDATE carousel
     SET
        namapic='$image',
        title='$title',
        caption='$caption'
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

        alert('Data berhasil diupdate');

        window.location=
        'carousel_tampil.php';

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

<title>Edit Carousel</title>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header text-white"
     style="background:#7B1113;">

    Edit Carousel

</div>

<div class="card-body">

<form method="post"
      enctype="multipart/form-data">

<div class="mb-3">

<label>Gambar Saat Ini</label>

<br>

<img
src="<?= $data['namapic']; ?>"
width="200"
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
value="<?= $data['namapic']; ?>">

</div>

<div class="mb-3">

<label>Title</label>

<input
type="text"
name="title"
value="<?= $data['title']; ?>"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Caption</label>

<textarea
name="caption"
class="form-control"
rows="4"
required><?= $data['caption']; ?></textarea>

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

Simpan

</button>

<a href="carousel_tampil.php"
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