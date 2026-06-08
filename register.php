<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

<div class="container mt-5">

<div class="card shadow mx-auto p-4"
     style="max-width:450px;">

<h3
class="text-center mb-4"
style="color:#7B1113;">

Register

</h3>

<form
method="POST"
action="register_proses.php">

<!-- USER -->
<div class="mb-3">

<label>Email / User</label>

<input
type="email"
name="user"

class="form-control
<?=
(
isset($_GET['userkosong'])
||
isset($_GET['userada'])
)
? 'is-invalid'
: '';
?>">

<?php
if(isset($_GET['userada'])){
?>

<div class="invalid-feedback">

User sudah terdaftar

</div>

<?php
}

elseif(isset($_GET['userkosong'])){
?>

<div class="invalid-feedback">

User wajib diisi

</div>

<?php
}
?>

</div>


<!-- PASSWORD -->
<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"

class="form-control
<?= isset($_GET['passkosong'])
? 'is-invalid'
: ''; ?>">

<?php
if(isset($_GET['passkosong'])){
?>

<div class="invalid-feedback">

Password wajib diisi

</div>

<?php
}
?>

</div>


<button
type="submit"
class="btn btn-success w-100">

Register

</button>

<a
href="login.php"
class="btn btn-secondary w-100 mt-2">

Kembali Login

</a>

</form>

</div>

</div>