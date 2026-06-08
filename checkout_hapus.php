<?php

include "conn.php";

$id = $_GET['id'];

mysqli_query(
$valid,
"DELETE FROM checkoutfinish
 WHERE no='$id'"
);

header(
"Location: tampil_checkout.php"
);

exit;

?>