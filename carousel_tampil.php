<?php
include "conn.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>

<title>Data Carousel</title>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header text-white"
             style="background:#7B1113;">

            <h4 class="mb-0">
                Data Carousel
            </h4>

        </div>

        <div class="card-body">

            <table
            class="table table-bordered
                   table-hover
                   align-middle
                   text-center">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th></th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                $sql =
                "SELECT * FROM carousel";

                $query =
                mysqli_query(
                    $valid,
                    $sql
                );

                while(
                    $data =
                    mysqli_fetch_array(
                    $query
                    )
                ){

                ?>

                    <tr>

                        <td>
                            <?= $no++; ?>
                        </td>

                        <td>

                            <img
                            src="<?= htmlspecialchars($data[1]); ?>"
                            width="120"
                            class="img-thumbnail">

                        </td>

                        <td>

                            <?= htmlspecialchars($data[2]); ?>

                        </td>

                        <td>

                            <?= htmlspecialchars($data[3]); ?>

                        </td>

                        <td>

                            <a
                            href="carousel_edit.php?id=<?= $data[0]; ?>"
                            class="btn btn-warning btn-sm">

                                Edit

                            </a>
                            <a
                            href="carousel_hapus.php?id=<?= $data[0]; ?>"
                            class="btn btn-danger btn-sm">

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