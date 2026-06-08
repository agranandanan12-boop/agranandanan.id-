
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

$user = trim($_POST['user']);
$password = trim($_POST['password']);

if($user==""){
    header("Location: admin.php?userkosong=1");
    exit;
}

if($password==""){
    header("Location: admin.php?passkosong=1");
    exit;
}

/* cek user sudah ada */
$cek = mysqli_query(
    $valid,
    "SELECT * FROM login
     WHERE user='$user'"
);

if(mysqli_num_rows($cek) > 0){

    header("Location: admin.php?userada=1");
    exit;
}

/* hash password */
$passwordHash =
password_hash(
    $password,
    PASSWORD_DEFAULT
);

/* simpan admin */
$simpan = mysqli_query(
    $valid,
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
        '0'
    )"
);

if($simpan){

    echo "
    <script>
    alert('Admin berhasil dibuat');
    window.location='login.php';
    </script>";

}else{

    echo "Gagal simpan : "
         . mysqli_error($valid);
}

mysqli_close($valid);

?>
```
