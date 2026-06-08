<?php
include "conn.php";
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Kategori</title>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header text-white"
             style="background:#7B1113;">

            <h4>Data Kategori</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Kode</th>
                        <th>Kategori</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                $sql =
                "SELECT * FROM kategori";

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

                        <td>
                            <?= $no++; ?>
                        </td>

                        <td>
                            <?= $data['kode']; ?>
                        </td>

                        <td>
                            <?= $data['kategori']; ?>
                        </td>

                        <td>

                            <a
                            href="kategori_edit.php?id=<?= $data['no']; ?>"
                            class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <a
                            href="kategori_hapus.php?id=<?= $data['no']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin hapus kategori ini?')">

                                Hapus

                            </a>

                        </td>

                    </tr>

                <?php
                }
                ?>

                </tbody>

            </table>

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