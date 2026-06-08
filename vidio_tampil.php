<?php
include "conn.php";
?>

<!DOCTYPE html>
<html>

<head>

<title>Data Video Youtube</title>

<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header text-white"
style="background:#7B1113;">

<h4>Data Video Youtube</h4>

</div>

<div class="card-body">

<table
class="table
table-bordered
table-hover">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Judul</th>
<th>Video</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

$sql =
"SELECT *
 FROM vidio_yt
 ORDER BY no DESC";

$query =
mysqli_query(
    $valid,
    $sql
);

while(
$data =
mysqli_fetch_assoc(
$query
)
){
?>

<tr>

<td>

<?= $no++; ?>

</td>

<td>

<?= $data['judul']; ?>

</td>

<td width="320">

<div
class="ratio ratio-16x9">

<iframe
src="<?= $data['link']; ?>"
title="<?= $data['judul']; ?>"
allowfullscreen>

</iframe>

</div>

</td>

<td width="120">

<a
href="youtube_hapus.php?id=<?= $data['no']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus video?')">

Hapus

</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

<a
href="dashboard.php"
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