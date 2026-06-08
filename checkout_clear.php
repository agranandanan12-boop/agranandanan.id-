<?php

include "conn.php";

mysqli_query(
$valid,
"DELETE FROM checkoutfinish"
);

header(
"Location: tampil_checkout.php"
);

exit;

?>