<!DOCTYPE html>
<html>
<head>
<title>Detail Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{ background:#ffe5e5; }
.card{
    border:2px solid #ff4d4d; 
    border-radius:18px;
}
.icon-big{
    font-size:70px; 
    color:#ff3333;
}
</style>
</head>

<body>

<?php
include_once("config.php");
$no = $_GET['no'];
$data = mysqli_fetch_array(mysqli_query($mysqli, "SELECT * FROM mahasiswa_ti WHERE no=$no"));
?>

<div class="container mt-5">

<div class="card shadow p-4 text-center">

<i class="fa-solid fa-user-graduate icon-big mb-3"></i>

<h3 class="fw-bold text-danger"><?php echo $data["nama"]; ?></h3>
<p class="text-muted">Mahasiswa Teknik Informatika</p>

<hr>

<table class="table table-bordered text-start">
<tr><th>NIM</th><td><i class="fa-solid fa-id-card"></i> <?= $data['nim'] ?></td></tr>
<tr><th>Umur</th><td><i class="fa-solid fa-calendar"></i> <?= $data['umur'] ?></td></tr>
<tr><th>Jenis Kelamin</th><td>

<?php
if ($data['jeniskelamin'] == 'perempuan') {
    echo "<i class='fa-solid fa-person-dress text-danger'></i> Perempuan";
} else {
    echo "<i class='fa-solid fa-person text-primary'></i> Laki-Laki";
}
?>

</td></tr>

<tr><th>Asal Sekolah</th><td><i class="fa-solid fa-school"></i> <?= $data['asalsekolah'] ?></td></tr>
</table>

<a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>

</div>
</div>

</body>
</html>
