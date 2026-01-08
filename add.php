<!DOCTYPE html>
<html>
<head>
<title>Tambah Data Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body { background:#ffe5e5; font-family:'Poppins'; }
.card { border:2px solid #ff4d4d; border-radius:16px; }
.btn-merah { background:#ff3333!important; color:white!important; }
.btn-merah:hover{ background:#cc0000!important; }
</style>
</head>

<body>
<div class="container mt-5">

<div class="card shadow p-4">
<h3 class="text-center text-danger mb-4">
    <i class="fa-solid fa-user-plus"></i> Tambah Data Mahasiswa
</h3>

<form action="add.php" method="post">

    <label class="fw-bold"><i class="fa-solid fa-id-card"></i> NIM</label>
    <input type="text" name="nim" class="form-control mb-3" required>

    <label class="fw-bold"><i class="fa-solid fa-user"></i> Nama</label>
    <input type="text" name="nama" class="form-control mb-3" required>

    <label class="fw-bold"><i class="fa-solid fa-hourglass"></i> Umur</label>
    <input type="number" name="umur" class="form-control mb-3" required>

    <label class="fw-bold"><i class="fa-solid fa-venus-mars"></i> Jenis Kelamin</label>
    <select name="jeniskelamin" class="form-control mb-3">
        <option value="laki-laki">👨 Laki-Laki</option>
        <option value="perempuan">👩 Perempuan</option>
    </select>

    <label class="fw-bold"><i class="fa-solid fa-school"></i> Asal Sekolah</label>
    <input type="text" name="asalsekolah" class="form-control mb-4" required>

    <button type="submit" name="Submit" class="btn btn-merah w-100">
        <i class="fa-solid fa-save"></i> Simpan Data
    </button>

</form>
<br>
<a href="index.php" class="btn btn-secondary w-100">
    <i class="fa-solid fa-arrow-left"></i> Kembali
</a>

</div>

</div>

<?php
if(isset($_POST['Submit'])) {
    include_once("config.php");

    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    $jeniskelamin = $_POST['jeniskelamin'];
    $asalsekolah = $_POST['asalsekolah'];

    $result = mysqli_query($mysqli, 
        "INSERT INTO mahasiswa_ti(nim,nama,umur,jeniskelamin,asalsekolah)
         VALUES('$nim','$nama','$umur','$jeniskelamin','$asalsekolah')");

    echo "<script>alert('Data berhasil ditambahkan'); window.location='index.php';</script>";
}
?>
</body>
</html>
