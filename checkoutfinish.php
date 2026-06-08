<?php
session_start();


include "conn.php";

if(!isset($_GET['id'])){

    header("Location: home2.php");
    exit;

}

$id = intval($_GET['id']);

$sql = "
SELECT *
FROM checkoutfinish
WHERE no='$id'
";

$query =
mysqli_query(
    $valid,
    $sql
);

if(!$query){

    die(
    mysqli_error($valid)
    );

}

$data =
mysqli_fetch_assoc(
    $query
);

if(!$data){

    echo "
    <div class='container mt-5'>
        <div class='alert alert-danger'>
            Data checkout tidak ditemukan
        </div>
    </div>
    ";

    exit;

}

include "navbar.php";
?>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

<div class="container mt-5">

    <div class="card mx-auto shadow border-0"
         style="max-width:600px;">

        <div class="card-header text-center text-white"
             style="background:#7B1113;">

            <h3>
                Checkout Berhasil
            </h3>

        </div>

        <div class="card-body p-4">

            <div class="text-center mb-4">

                <h5>
                    Terima kasih telah berbelanja
                </h5>

                <span class="badge bg-success fs-6">

                    <?= htmlspecialchars(
                    $data['invoice']
                    ); ?>

                </span>

            </div>

            <table class="table">

                <tr>
                    <th>Produk</th>
                    <td>

                        <?= htmlspecialchars(
                        $data['namabarang']
                        ); ?>

                    </td>
                </tr>

                <tr>
                    <th>Pembeli</th>
                    <td>

                        <?= htmlspecialchars(
                        $data['pembeli']
                        ); ?>

                    </td>
                </tr>

                <tr>
                    <th>Rekening</th>
                    <td>

                        <?= htmlspecialchars(
                        $data['rekbank']
                        ); ?>

                    </td>
                </tr>

                <tr>
                    <th>Jumlah</th>
                    <td>

                        <?= $data['qty']; ?>

                    </td>
                </tr>

                <tr>
                    <th>Total</th>

                    <td class="fw-bold text-danger">

                        Rp
                        <?= number_format(
                        $data['qty1'],
                        0,
                        ",",
                        "."
                        ); ?>

                    </td>

                </tr>

            </table>

            <a href="home2.php"
               class="btn btn-success w-100">

                Kembali Belanja

            </a>

        </div>

    </div>

</div>

<?php
mysqli_close($valid);
include "footer.php";
?>