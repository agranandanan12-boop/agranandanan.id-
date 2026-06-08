<?php
include "conn.php";

if(isset($_POST['simpan'])){

    $title =
    $_POST['title'];

    $caption =
    $_POST['caption'];

    $namaFile =
    $_FILES['namapic']['name'];

    $tmp =
    $_FILES['namapic']['tmp_name'];

    $folder =
    "upload/" .
    $namaFile;

    move_uploaded_file(
        $tmp,
        $folder
    );

    $sql =
    "INSERT INTO carousel
    (
        namapic,
        title,
        caption
    )

    VALUES
    (
        '$folder',
        '$title',
        '$caption'
    )";

    $jalan =
    mysqli_query(
        $valid,
        $sql
    );

    if($jalan){

        header("Location: carousel_tampil.php");
        exit;

    }else{

        echo mysqli_error($valid);
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Carousel</title>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header text-white"
     style="background:#7B1113;">

<h4 class="mb-0">Tambah Carousel</h4>

</div>

<div class="card-body">

<form method="post" enctype="multipart/form-data">

<div class="mb-3">

<label>Gambar</label>

<input type="file"
       name="namapic"
       class="form-control"
       required>

</div>

<div class="mb-3">

<label>Title</label>

<input type="text"
       name="title"
       class="form-control"
       required>

</div>

<div class="mb-3">

<label>Caption</label>

<textarea name="caption"
          class="form-control"
          rows="4"
          required></textarea>

</div>

<button type="submit"
        name="simpan"
        class="btn btn-success">

Simpan

</button>

<a href="dashboard.php"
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