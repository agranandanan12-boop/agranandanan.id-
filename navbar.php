
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "conn.php";
?>

<nav class="navbar navbar-expand-lg shadow-sm"
     style="background-color:#7B1113;">

<div class="container">

    <!-- LOGO -->
    <a class="navbar-brand
              text-white
              fw-bold
              d-flex
              align-items-center"
       href="home2.php">

        <img
        src="tanjiro.jpg"
        width="55"
        height="55"
        class="me-2 rounded-circle">

        Agra

    </a>

    <!-- TOGGLER -->
    <button
    class="navbar-toggler"
    type="button"
    data-bs-toggle="collapse"
    data-bs-target="#navbarSupportedContent">

        <span class="navbar-toggler-icon"></span>

    </button>

    <div
    class="collapse navbar-collapse"
    id="navbarSupportedContent">

        <ul
        class="navbar-nav me-auto mb-2 mb-lg-0">

            <!-- HOME -->
            <li class="nav-item">

                <a
                class="nav-link text-white"
                href="home2.php">

                    Home

                </a>

            </li>

            <!-- KATEGORI -->
            <li class="nav-item dropdown">

                <a
                class="nav-link dropdown-toggle text-white"
                href="#"
                role="button"
                data-bs-toggle="dropdown">

                    Kategori

                </a>

                <ul class="dropdown-menu">

                    <?php

                    $bacasql =
                    "SELECT * FROM kategori";

                    $bacaquery =
                    mysqli_query(
                        $valid,
                        $bacasql
                    );

                    while(
                    $databaris =
                    mysqli_fetch_assoc(
                        $bacaquery
                    )){
                    ?>

                    <li>

                        <a
                        class="dropdown-item"
                        href="home2.php?kode=<?= $databaris['kode']; ?>">

                            <?= $databaris['kategori']; ?>

                        </a>

                    </li>

                    <?php } ?>

                </ul>

            </li>

            <!-- DASHBOARD ADMIN -->
            <?php
            if(
                isset($_SESSION['status'])
                &&
                $_SESSION['status'] == "0"
            ){
            ?>

            <li class="nav-item">

                <a
                class="nav-link text-white"
                href="dashboard.php">

                    Dashboard

                </a>

            </li>

            <?php } ?>

        </ul>

        <!-- SEARCH -->
        <form
        class="d-flex me-3"
        method="GET"
        action="home2.php">

            <input
            class="form-control me-2"
            type="search"
            name="cari"
            placeholder="Cari produk...">

            <button
            class="btn btn-light"
            type="submit">

                Search

            </button>

        </form>

        <!-- MENU USER -->
        <ul class="navbar-nav">

            <?php if(isset($_SESSION['username'])){ ?>

            <li class="nav-item">

                <span class="nav-link text-white">

                    User :
                    <?= explode("@", $_SESSION['username'])[0]; ?>

                </span>

            </li>

            <li class="nav-item">

                <a
                class="nav-link text-warning fw-bold"
                href="logout.php">

                    Logout

                </a>

            </li>

            <?php }else{ ?>

            <li class="nav-item">

                <a
                class="nav-link text-white"
                href="login.php">

                    Login

                </a>

            </li>

            <li class="nav-item">

                <a
                class="nav-link text-warning fw-bold"
                href="register.php">

                    Register

                </a>

            </li>

            <?php } ?>

        </ul>

    </div>

</div>

</nav>
```
