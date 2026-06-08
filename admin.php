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
?>


<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

<div class="container mt-5">

<div class="card shadow mx-auto p-4"
     style="max-width:450px;">

<h3
class="text-center mb-4"
style="color:#7B1113;">

Register Admin

</h3>

<form
method="POST"
action="admin_proses.php">

<!-- USER -->
<div class="mb-3">

<label>Email Admin</label>

<input
type="email"
name="user"
class="form-control"
required>

</div>

<!-- PASSWORD -->
<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<!-- STATUS ADMIN -->
<input
type="hidden"
name="status"
value="0">

<button
type="submit"
class="btn btn-danger w-100">

Buat Akun Admin

</button>

<a
href="login.php"
class="btn btn-secondary w-100 mt-2">

Kembali Login

</a>
<a
href="dashboard.php"
class="btn btn-warning w-20 mt-2">

ke dashboard

</a>

</form>

</div>

</div>
```
