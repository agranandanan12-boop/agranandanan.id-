<div class="container mt-4">

    <div class="row g-4">

<?php
include "conn.php";

/* SEARCH */
if(
isset($_GET['cari'])
&&
$_GET['cari'] != ""
){

    $cari =
    mysqli_real_escape_string(
        $valid,
        $_GET['cari']
    );

    $bacasqlte = "
    SELECT *
    FROM produk
    WHERE namaproduk
    LIKE '%$cari%'
    ORDER BY no DESC
    ";
}

/* FILTER KATEGORI */
elseif(
isset($_GET['kode'])
&&
$_GET['kode'] != ""
){

    $kode =
    mysqli_real_escape_string(
        $valid,
        $_GET['kode']
    );

    $bacasqlte = "
    SELECT *
    FROM produk
    WHERE kode='$kode'
    ORDER BY no DESC
    ";
}

/* DEFAULT */
else{

    $bacasqlte = "
    SELECT *
    FROM produk
    ORDER BY no DESC
    ";
}

/* query */
$bacaquery =
mysqli_query(
    $valid,
    $bacasqlte
);

/* kalau error */
if(!$bacaquery){

    die(
    "Error SQL : "
    .
    mysqli_error($valid)
    );

}

/* kalau kosong */
if(
mysqli_num_rows(
$bacaquery
) == 0
){
?>

<div class="col-12">

    <div
    class="alert alert-warning text-center">

        Belum ada produk di kategori ini

    </div>

</div>

<?php
}

/* tampil data */
while(
$databaris =
mysqli_fetch_assoc(
$bacaquery
)
){
?>

<div class="col-md-4 d-flex">

    <div
    class="card shadow-sm w-100 h-100">

        <!-- header -->
        <h5
        class="card-header
        text-center
        text-white"
        style="background:#7B1113;">

            PRODUK

        </h5>

        <!-- gambar -->
        <img
        src="<?= $databaris['image']; ?>"
        class="card-img-top img-fluid"
        style="
        height:220px;
        object-fit:contain;
        padding:15px;
        "
        alt="<?= $databaris['namaproduk']; ?>">

        <!-- isi -->
        <div
        class="card-body
        d-flex
        flex-column">

            <h5
            class="card-title
            text-center">

                <?= $databaris['namaproduk']; ?>

            </h5>

            <p class="card-text">

                <?= $databaris['ket']; ?>

            </p>

            <p
            class="fw-bold
            fs-5
            text-center mt-auto"
            style="color:#7B1113;">

                Rp
                <?= number_format(
                    $databaris['harga'],
                    0,
                    ",",
                    "."
                ); ?>

            </p>

            <!-- checkout -->
            <a
            href="checkout.php?produk=<?= urlencode($databaris['namaproduk']); ?>&harga=<?= $databaris['harga']; ?>&image=<?= urlencode($databaris['image']); ?>"
            class="btn btn-primary w-100">

                Checkout

            </a>

        </div>

    </div>

</div>

<?php
}

mysqli_close($valid);
?>

    </div>

</div>