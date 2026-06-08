<?php
include "conn.php";

/* cek ada id */
if(isset($_GET['id'])){

    $id =
    intval(
        $_GET['id']
    );

    $sql =
    "DELETE FROM kategori
     WHERE no='$id'";

    $jalan =
    mysqli_query(
        $valid,
        $sql
    );

    if($jalan){

        header(
        "Location: kategori_tampil.php"
        );

        exit;

    }else{

        echo
        "Error : "
        .
        mysqli_error(
        $valid
        );

    }

}else{

    header(
    "Location: kategori_tampil.php"
    );

    exit;

}

mysqli_close($valid);
?>