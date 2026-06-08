<?php
include "conn.php";

/* HAPUS SATU DATA */
if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query(
        $valid,
        "DELETE FROM checkoutfinish
         WHERE no='$id'"
    );

    header("Location: tampil_checkout.php");
    exit;
}

/* CLEAR SEMUA DATA */
if(isset($_POST['clear'])){

    mysqli_query(
        $valid,
        "TRUNCATE TABLE checkoutfinish"
    );

    header("Location: tampil_checkout.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Checkout</title>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header text-white"
             style="background:#7B1113;">

            <h4>Data Checkout</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Pembeli</th>
                        <th>Invoice</th>
                        <th>Rekening</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                $sql =
                "SELECT * FROM checkoutfinish";

                $query =
                mysqli_query(
                    $valid,
                    $sql
                );

                while(
                    $data =
                    mysqli_fetch_array($query)
                ){

                ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= $data[1]; ?></td>

                        <td><?= $data[2]; ?></td>

                        <td><?= $data[3]; ?></td>

                        <td><?= $data[4]; ?></td>

                        <td>

                            Rp <?= number_format(
                                $data[5],
                                0,
                                ",",
                                "."
                            ); ?>

                        </td>

                        <td><?= $data[6]; ?></td>

                        <td>

                            Rp <?= number_format(
                                $data[7],
                                0,
                                ",",
                                "."
                            ); ?>

                        </td>

                        <td>

                            <a
                            href="?hapus=<?= $data[0]; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin hapus data ini?')">

                                Hapus

                            </a>

                        </td>

                    </tr>

                <?php
                }
                ?>

                </tbody>

            </table>

            <div class="d-flex gap-2">

                <form method="POST">

                    <button
                    type="submit"
                    name="clear"
                    class="btn btn-danger"
                    onclick="return confirm('Yakin hapus semua data checkout?')">

                        Clear Semua

                    </button>

                </form>

                <a href="dashboard.php"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>

<?php
mysqli_close($valid);
?>