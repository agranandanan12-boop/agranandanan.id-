<?php
session_start();
include "conn.php";

if(
!isset($_SESSION['username'])
||
$_SESSION['status'] != 0
){
    header("Location: login.php");
    exit;
}

if(isset($_POST['simpan'])){

    $judul =
    $_POST['judul'];

    $link =
    $_POST['link'];

    $sql =
    "INSERT INTO vidio_yt
    (
        link,
        judul
    )
    VALUES
    (
        '$link',
        '$judul'
    )";

    $jalan =
    mysqli_query(
        $valid,
        $sql
    );

    if($jalan){

        header(
        "Location: vidio_tambah.php"
        );
        exit;

    }else{

        echo mysqli_error($valid);

    }
}
?>

<link href="bott/css/bootstrap.min.css"
rel="stylesheet">

<div class="container mt-4">

<div class="card shadow">

<div class="card-header text-white"
style="background:#7B1113;">

<h4>Tambah Video Youtube</h4>

</div>

<div class="card-body">

<form method="post">

<div class="mb-3">

<label>Judul Video</label>

<input
type="text"
name="judul"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Link Embed Youtube</label>

<input
type="text"
name="link"
class="form-control"
placeholder="https://www.youtube.com/embed/xxxx"
required>

</div>

<button
type="submit"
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