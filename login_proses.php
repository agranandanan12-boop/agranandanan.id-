<?php
session_start();

include "conn.php";

$user =
$_POST['user'] ?? '';

$password =
$_POST['password'] ?? '';

/* amankan */
$user =
mysqli_real_escape_string(
    $valid,
    $user
);

/* cari user */
$sql =
"SELECT *
 FROM login
 WHERE user='$user'
 LIMIT 1";

$query =
mysqli_query(
    $valid,
    $sql
);

/* user ada */
if(
mysqli_num_rows($query) > 0
){

    $data =
    mysqli_fetch_assoc(
        $query
    );

    /* cek hash */
    if(
    password_verify(
        $password,
        $data['password']
    )
    ){

        $_SESSION['username'] =
        $data['user'];

        $_SESSION['status'] =
        $data['status'];

        /* admin */
        if(
        $data['status']=="0"
        ){

            header(
            "Location: dashboard.php"
            );

            exit;
        }

        /* user */
        else{

            header(
            "Location: home2.php"
            );

            exit;
        }

    }

    /* password salah */
    else{

        echo "

        <script>

        alert('Password salah');

        window.location=
        'login.php';

        </script>

        ";
    }

}

/* user ga ada */
else{

    echo "

    <script>

    alert('User tidak ditemukan');

    window.location=
    'login.php';

    </script>

    ";
}

mysqli_close($valid);
?>