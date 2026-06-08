<?php
session_start();

/* hapus semua session */
session_unset();

/* destroy session */
session_destroy();

/* balik ke login */
header("Location: home2.php");
exit;
?>