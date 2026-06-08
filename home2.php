<link href="bott/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <script src="bott/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<title></title>

<?php include "navbar.php";?>
<?php include "carousel.php" ; ?>
<?php include "card.php" ; ?>


<div class="container mt-5">

  <div class="row g-4">

    <!-- VIDEO kiri -->

<div class="col-md-6">

<?php
include "conn.php";

$sql =
"SELECT *
 FROM vidio_yt
 ORDER BY no DESC
 LIMIT 1";

$query =
mysqli_query(
    $valid,
    $sql
);

$data =
mysqli_fetch_assoc(
    $query
);
?>

<?php if($data){ ?>

    <h5 class="mb-3">

        <?= $data['judul']; ?>

    </h5>

    <div
    class="ratio ratio-16x9
    shadow
    rounded
    overflow-hidden">

        <iframe
        src="<?= $data['link']; ?>"
        title="<?= $data['judul']; ?>"
        allowfullscreen>

        </iframe>

    </div>

<?php }else{ ?>

    <div
    class="alert alert-warning
    text-center">

        Belum ada video

    </div>

<?php } ?>

</div>

    <!-- PRODUK kanan -->
    <div class="col-md-6">

<?php
include "conn.php";

if(isset($_GET['kode'])){

    $bacasql =
    "SELECT * FROM produk
     WHERE kode='$_GET[kode]'
     LIMIT 1";

}else{

    $bacasql =
    "SELECT * FROM produk
     GROUP BY kode";

}

$bacaquery =
mysqli_query($valid,$bacasql);

while(
$databaris =
mysqli_fetch_array($bacaquery)
){
?>

      <div class="card mb-3 shadow-sm">

        <div class="row g-0 align-items-center">

          <!-- gambar -->
          <div class="col-4">

            <img
              src="<?= $databaris[5]; ?>"
              class="img-fluid rounded-start"
              style="
              height:120px;
              width:100%;
              object-fit:contain;
              ">

          </div>

          <!-- isi -->
          <div class="col-8">

            <div class="card-body">

              <h6 class="card-title">

                <?= $databaris[2]; ?>

              </h6>

           <p class="card-text">

            <?= $databaris[3]; ?>

          </p>

            </div>

          </div>

        </div>

      </div>

<?php
}

mysqli_close($valid);
?>

    </div>

  </div>

</div>
<?php include "footer.php" ; ?>