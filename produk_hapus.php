<?php
include "conn.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql =
    "DELETE FROM produk
     WHERE no='$id'";

    if(
        mysqli_query(
            $valid,
            $sql
        )
    ){

        header(
            "Location: produk_tampil.php"
        );
        exit;

    }else{

        echo mysqli_error(
            $valid
        );

    }

}else{

    header(
        "Location: produk_tampil.php"
    );
    exit;

}

mysqli_close($valid);
?>