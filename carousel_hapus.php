<?php

include "conn.php";

$id = $_GET['id'];

mysqli_query(
$valid,
"DELETE FROM carousel
 WHERE no='$id'"
);

header(
"Location: carousel_tampil.php"
);

exit;

?>