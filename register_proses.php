<?php
include "conn.php";

$user =
trim($_POST['user']);

$password =
trim($_POST['password']);


/* user kosong */
if($user==""){

header("Location: register.php?userkosong=1");
exit;

}


/* password kosong */
if($password==""){

header("Location: register.php?passkosong=1");
exit;

}


/* cek user */
$sqlcek =
"SELECT *
 FROM login
 WHERE user='$user'";

$cek =
mysqli_query(
$valid,
$sqlcek
);


/* sudah ada */
if(
mysqli_num_rows($cek) > 0
){

header("Location: register.php?userada=1");
exit;

}


/* HASH PASSWORD */
$passwordHash =
password_hash(
$password,
PASSWORD_DEFAULT
);


/* simpan */
$sql =
"INSERT INTO login
(
user,
password,
status
)

VALUES
(
'$user',
'$passwordHash',
'1'
)";


$simpan =
mysqli_query(
$valid,
$sql
);


/* berhasil */
if($simpan){

header("Location: login.php");
exit;

}


/* gagal */
else{

echo
"Gagal simpan : "
.
mysqli_error($valid);

}

mysqli_close($valid);
?>