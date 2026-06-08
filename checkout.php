
<?php
session_start();

/* WAJIB LOGIN */
if (!isset($_SESSION['username'])) {
    header("Location: login.php?pesan=login_dulu");
    exit;
}

include "conn.php";

/* AMBIL DATA PRODUK */
$produk = isset($_GET['produk'])
    ? mysqli_real_escape_string($valid, $_GET['produk'])
    : '';

$harga = isset($_GET['harga'])
    ? (int)$_GET['harga']
    : 0;

$image = isset($_GET['image'])
    ? $_GET['image']
    : '';

/* INVOICE OTOMATIS */
$invoiceOtomatis =
"INV-" .
date("Ymd") .
"-" .
rand(1000,9999);

/* PROSES CHECKOUT */
if(isset($_POST['checkout'])){

    $pembeli = $_SESSION['username'];

    $invoice = $_POST['invoice'];

    $rekbank = mysqli_real_escape_string(
        $valid,
        $_POST['rekbank']
    );

    $qty = (int)$_POST['qty'];

    if($qty < 1){
        $qty = 1;
    }

    $total = $harga * $qty;

    $sql = "
    INSERT INTO checkoutfinish
    (
        pembeli,
        namabarang,
        invoice,
        rekbank,
        harga,
        qty,
        qty1
    )
    VALUES
    (
        '$pembeli',
        '$produk',
        '$invoice',
        '$rekbank',
        '$harga',
        '$qty',
        '$total'
    )";

    $query = mysqli_query(
        $valid,
        $sql
    );

    if($query){

        $id = mysqli_insert_id(
            $valid
        );

        header(
        'Location: checkoutfinish.php?id=' . $id
        );

        exit;

    }else{

        echo "
        <div class='alert alert-danger'>
        Gagal menyimpan data :
        ".mysqli_error($valid)."
        </div>";

    }
}
?>

<link href="bott/css/bootstrap.min.css" rel="stylesheet">
<script src="bott/js/bootstrap.bundle.min.js"></script>

<?php include "navbar.php"; ?>

<div class="container mt-5">

<div class="row gx-5">

<div class="col-md-6">

<div class="p-4 bg-light rounded shadow">

<h4>
Nama Produk :
<?= htmlspecialchars($produk) ?>
</h4>

<h5>
Harga :
Rp <?= number_format(
$harga,
0,
",",
"."
) ?>
</h5>

<img
src="<?= htmlspecialchars($image) ?>"
class="img-fluid"
style="max-height:300px;">

</div>

</div>

<div class="col-md-6">

<div class="p-4 bg-light rounded shadow">

<form method="post">

<div class="mb-3">

<label>Pembeli</label>

<input
type="text"
class="form-control"
value="<?= $_SESSION['username']; ?>"
readonly>

</div>

<div class="mb-3">

<label>No Invoice</label>

<input
type="text"
name="invoice"
class="form-control"
value="<?= $invoiceOtomatis; ?>"
readonly>

</div>

<div class="mb-3">

<label>Rekening Bank</label>

<input
type="text"
name="rekbank"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
Jumlah Pesanan
</label>

<input
type="number"
id="jum"
name="qty"
class="form-control"
min="1"
value="1"
onkeyup="manggil()"
onchange="manggil()">

</div>

<p>
Harga :
<b id="harbar"></b>
</p>

<p>
Total :
<b id="total"></b>
</p>

<button
type="submit"
name="checkout"
class="btn btn-success w-100 mb-2">

Checkout

</button>

<button
type="button"
class="btn btn-secondary w-100"
onclick="history.back()">

Kembali

</button>

</form>

</div>

</div>

</div>

</div>

<script>

var harga = <?= $harga ?>;

document.getElementById(
"harbar"
).innerHTML =
"Rp " +
harga.toLocaleString("id-ID");

function manggil(){

    var jumlah =
    document.getElementById("jum").value;

    var total =
    harga * jumlah;

    document.getElementById(
    "total"
    ).innerHTML =
    "Rp " +
    total.toLocaleString("id-ID");
}

window.onload = manggil;

</script>

<?php
mysqli_close($valid);
include "footer.php";
?>
```
