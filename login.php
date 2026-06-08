<link href="bott/css/bootstrap.min.css"
      rel="stylesheet">

<div class="container mt-5">

<div class="card shadow mx-auto p-4"
     style="max-width:400px;">

<h3 class="text-center mb-4"
    style="color:#7B1113;">

Login

</h3>

<form
method="POST"
action="login_proses.php">

<!-- USER -->
<div class="mb-3">

<label>User</label>

<input
type="text"
name="user"

class="form-control
<?= isset($_GET['error'])
? 'is-invalid'
: ''; ?>"

required>

<?php
if(isset($_GET['error'])){
?>

<div class="invalid-feedback">

Username / Password salah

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
<?= isset($_GET['error'])
? 'is-invalid'
: ''; ?>"

required>

<?php
if(isset($_GET['error'])){
?>

<div class="invalid-feedback">

Username / Password salah

</div>

<?php
}
?>

</div>

<button
type="submit"
class="btn btn-success w-100">

Login

</button>
<a
href="register.php"
class="btn btn-secondary w-100 mt-2">

Register

</a>
<a
href="home2.php"
class="btn btn-warning w-25 mt-2">

kembali

</a>

</form>

</div>

</div>