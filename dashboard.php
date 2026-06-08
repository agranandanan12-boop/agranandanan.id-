<?php
session_start();

if(
    !isset($_SESSION['status'])
    ||
    $_SESSION['status'] != "0"
){

    header("Location: home2.php");
    exit;

}






include "conn.php";

/* CEK LOGIN */
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

/* CEK ADMIN */
$isAdmin = false;

if (
    isset($_SESSION['status']) &&
    $_SESSION['status'] == "0"
) {
    $isAdmin = true;
}

/* TOTAL PEMBELI */
$jumlahPembeli = mysqli_fetch_assoc(
    mysqli_query(
        $valid,
        "SELECT COUNT(DISTINCT pembeli) AS jumlah
         FROM checkoutfinish"
    )
);

/* TOTAL PENJUALAN */
$totalHarga = mysqli_fetch_assoc(
    mysqli_query(
        $valid,
        "SELECT SUM(qty1) AS total
         FROM checkoutfinish"
    )
);

/* DATA PRODUK TERJUAL */
$sqlProduk = "
SELECT
    namabarang,
    SUM(qty) AS total_terjual
FROM checkoutfinish
GROUP BY namabarang
ORDER BY total_terjual DESC
";

$queryProduk = mysqli_query($valid, $sqlProduk);

/* DATA GRAFIK */
$grafikSql = "
SELECT
    namabarang,
    SUM(qty) AS jumlah
FROM checkoutfinish
GROUP BY namabarang
ORDER BY jumlah DESC
";

$grafikQuery = mysqli_query($valid, $grafikSql);

$label = [];
$data  = [];

while ($row = mysqli_fetch_assoc($grafikQuery)) {
    $label[] = $row['namabarang'];
    $data[]  = $row['jumlah'];
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard Admin</title>

<link href="bott/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#f5f5f5;
}

.sidebar{
    min-height:600px;
    border-right:1px solid #ccc;
}

.menu-admin a{
    display:block;
    padding:10px;
    text-decoration:none;
    color:black;
    border-radius:5px;
    margin-bottom:5px;
}

.menu-admin a:hover{
    background:#7B1113;
    color:white;
}

.disabled-menu{
    pointer-events:none;
    opacity:0.5;
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-dark text-white">

<div class="d-flex justify-content-between">

<h4>Dashboard Admin</h4>

<div>

<span>
Login :
<b>
<?= explode("@", $_SESSION['username'])[0]; ?>
</b>
</span>

<a href="logout.php"
class="btn btn-danger btn-sm">

Logout

</a>
            <li class="nav-item">

                <a
                class="nav-link text-warning fw-"
                href="admin_proses.php">

                    Buat akun admin

                </a>

            </li>

</div>

</div>

</div>

<div class="card-body">

<div class="row">

<!-- SIDEBAR -->
<div class="col-md-3 sidebar">

<div class="menu-admin">

<h5>Tambah Data</h5>

<a href="<?= $isAdmin ? 'carousel_tambah.php' : '#'; ?>"
class="<?= !$isAdmin ? 'disabled-menu' : ''; ?>">
 Carousel
</a>

<a href="<?= $isAdmin ? 'vidio_tambah.php' : '#'; ?>"
class="<?= !$isAdmin ? 'disabled-menu' : ''; ?>">
 Video
</a>

<a href="<?= $isAdmin ? 'kategori_tambah.php' : '#'; ?>"
class="<?= !$isAdmin ? 'disabled-menu' : ''; ?>">
 Kategori
</a>

<a href="<?= $isAdmin ? 'produk_tambah.php' : '#'; ?>"
class="<?= !$isAdmin ? 'disabled-menu' : ''; ?>">
 Produk
</a>

<hr>

<h5>Tampilkan Data</h5>

<a href="<?= $isAdmin ? 'carousel_tampil.php' : '#'; ?>"
class="<?= !$isAdmin ? 'disabled-menu' : ''; ?>">
  Carousel
</a>

<a href="<?= $isAdmin ? 'vidio_tampil.php' : '#'; ?>"
class="<?= !$isAdmin ? 'disabled-menu' : ''; ?>">
 Video Youtube
</a>

<a href="<?= $isAdmin ? 'kategori_tampil.php' : '#'; ?>"
class="<?= !$isAdmin ? 'disabled-menu' : ''; ?>">
  Kategori
</a>

<a href="<?= $isAdmin ? 'produk_tampil.php' : '#'; ?>"
class="<?= !$isAdmin ? 'disabled-menu' : ''; ?>">
 Produk
</a>

<a href="<?= $isAdmin ? 'tampil_checkout.php' : '#'; ?>"
class="<?= !$isAdmin ? 'disabled-menu' : ''; ?>">
 Checkout
</a>

<hr>

<a href="<?= $isAdmin ? 'home2.php' : '#'; ?>"
class="btn btn-secondary w-100 fw-bold <?= !$isAdmin ? 'disabled-menu' : ''; ?>"
style="
padding:12px;
font-size:16px;
border-radius:10px;
box-shadow:0 4px 10px rgba(0,0,0,0.2);
">

Masuk ke Home

</a>

</div>

</div>

<!-- KONTEN -->
<div class="col-md-9">

<!-- TOTAL PEMBELI DAN PENJUALAN -->
<div class="row g-3 mb-4">

<div class="col-md-6">

<div class="card shadow border-0 text-center">

<div class="card-body">

<h6 class="text-muted">
Total Pembeli
</h6>

<h2 style="color:#7B1113;font-weight:bold;">
<?= $jumlahPembeli['jumlah']; ?>
</h2>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card shadow border-0 text-center">

<div class="card-body">

<h6 class="text-muted">
Total Penjualan
</h6>

<h2 style="color:#198754;font-weight:bold;">
Rp <?= number_format(
$totalHarga['total'] ?? 0,
0,
",",
"."
); ?>
</h2>

</div>

</div>

</div>

</div>

<!-- PRODUK TERJUAL -->
<div class="row g-3 mb-4">

<?php while($produk = mysqli_fetch_assoc($queryProduk)) { ?>

<div class="col-lg-3 col-md-6">

<div class="card shadow border-0 text-center h-100">

<div class="card-body">

<h5 class="text-muted">
<?= htmlspecialchars($produk['namabarang']); ?>
</h5>

<h2 style="color:#7B1113;font-weight:bold;">
<?= $produk['total_terjual']; ?>
</h2>

<small>Produk Terjual</small>

</div>

</div>

</div>

<?php } ?>

</div>

<!-- GRAFIK -->
<div class="card shadow border-0">

<div class="card-header text-white fw-bold"
style="background:#7B1113;">

Grafik Penjualan Produk

</div>

<div class="card-body">

<div style="height:400px;">

<canvas id="grafikPenjualan"></canvas>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

<script>

new Chart(
document.getElementById("grafikPenjualan"),
{
type:"bar",

data:{

labels:
<?= json_encode($label); ?>,

datasets:[{

label:
"Jumlah Produk Terjual",

data:
<?= json_encode($data); ?>,

backgroundColor:[
"#7B1113",
"#198754",
"#0d6efd",
"#ffc107",
"#6f42c1",
"#20c997",
"#dc3545"
]

}]

},

options:{

responsive:true,

plugins:{
legend:{
display:true
}
},

scales:{
y:{
beginAtZero:true
}
}

}

});

</script>

</body>
</html>

<?php
mysqli_close($valid);
?>
```
