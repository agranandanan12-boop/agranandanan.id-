<?php
include "conn.php";
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Produk</title>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header text-white"
             style="background:#7B1113;">

            <h4>Data Produk</h4>

        </div>

        <div class="card-body">

            <div class="row">

            <?php

            $sql =
            "SELECT * FROM produk";

            $query =
            mysqli_query(
                $valid,
                $sql
            );

            while(
                $data =
                mysqli_fetch_assoc($query)
            ){

            ?>

                <div class="col-md-4 mb-4">

                    <div class="card shadow h-100">

                        <img
                        src="<?= $data['image']; ?>"
                        class="card-img-top"
                        style="
                        height:220px;
                        object-fit:contain;
                        ">

                        <div class="card-body">

                            <h5>
                                <?= $data['namaproduk']; ?>
                            </h5>

                            <p>
                                <?= $data['ket']; ?>
                            </p>

                            <h6
                            style="color:#7B1113;">

                                Rp
                                <?= number_format(
                                    $data['harga'],
                                    0,
                                    ",",
                                    "."
                                ); ?>

                            </h6>
                            <div class="d-grid gap-2">

    <a
    href="produk_edit.php?id=<?= $data['no']; ?>"
    class="btn btn-warning">

        Edit

    </a>

    <a
    href="produk_hapus.php?id=<?= $data['no']; ?>"
    class="btn btn-danger"
    onclick="return confirm('Yakin hapus produk ini?')">

        Hapus

    </a>

</div>  
                        </div>

                    </div>

                </div>

            <?php
            }
            ?>

            </div>

            <a href="dashboard.php"
               class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

</div>

</body>
</html>

<?php
mysqli_close($valid);
?>