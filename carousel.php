<?php
include "conn.php";

/* ambil data carousel */
$sql =
"SELECT *
 FROM carousel
 ORDER BY no DESC";

$query =
mysqli_query(
    $valid,
    $sql
);

/* simpan ke array */
$dataCarousel = [];

while(
    $row =
    mysqli_fetch_assoc($query)
){
    $dataCarousel[] = $row;
}
?>

<style>

#carouselExampleDark{
    max-width:1000px;
    margin:auto;
}

#carouselExampleDark img{
    width:100%;
    height:500px;
    object-fit:cover;
    border-radius:12px;
}

.carousel-caption{
    background:rgba(0,0,0,0.35);
    border-radius:10px;
    padding:10px;
}

@media(max-width:768px){

    #carouselExampleDark img{
        height:250px;
    }

}

</style>

<?php if(count($dataCarousel) > 0){ ?>

<div
id="carouselExampleDark"
class="carousel slide mt-3"
data-bs-ride="carousel">

    <!-- indikator -->
    <div class="carousel-indicators">

    <?php foreach($dataCarousel as $i => $row){ ?>

        <button
        type="button"
        data-bs-target="#carouselExampleDark"
        data-bs-slide-to="<?= $i ?>"
        class="<?= ($i==0) ? 'active' : '' ?>"
        <?= ($i==0) ? 'aria-current="true"' : '' ?>>
        </button>

    <?php } ?>

    </div>

    <!-- isi -->
    <div class="carousel-inner">

    <?php foreach($dataCarousel as $i => $data){ ?>

        <div
        class="carousel-item
        <?= ($i==0) ? 'active' : '' ?>">

            <img
            src="<?= htmlspecialchars($data['namapic']); ?>"
            class="d-block w-100"
            alt="<?= htmlspecialchars($data['title']); ?>">

            <div
            class="carousel-caption
            d-none
            d-md-block
            text-white">

                <h5>
                    <?= htmlspecialchars($data['title']); ?>
                </h5>

                <p>
                    <?= htmlspecialchars($data['caption']); ?>
                </p>

            </div>

        </div>

    <?php } ?>

    </div>

    <!-- tombol prev -->
    <button
    class="carousel-control-prev"
    type="button"
    data-bs-target="#carouselExampleDark"
    data-bs-slide="prev">

        <span
        class="carousel-control-prev-icon">
        </span>

    </button>

    <!-- tombol next -->
    <button
    class="carousel-control-next"
    type="button"
    data-bs-target="#carouselExampleDark"
    data-bs-slide="next">

        <span
        class="carousel-control-next-icon">
        </span>

    </button>

</div>

<?php }else{ ?>

<div class="container mt-3">

    <div
    class="alert alert-warning text-center">

        Belum ada carousel

    </div>

</div>

<?php } ?>

<?php
mysqli_close($valid);
?>