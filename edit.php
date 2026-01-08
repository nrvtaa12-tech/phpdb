<?php
include_once("config.php");

$no = $_GET['no'];

$result = mysqli_query($mysqli, "SELECT * FROM mahasiswa_ti WHERE no=$no");

while ($data = mysqli_fetch_array($result)) {
    $nim = $data['nim'];
    $nama = $data['nama'];
    $umur = $data['umur'];
    $jeniskelamin = $data['jeniskelamin'];
    $asalsekolah = $data['asalsekolah'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #ffe6e6;
        }
        .card {
            border-radius: 12px;
        }
        .btn-danger {
            background-color: #cc0000;
        }
        .btn-danger:hover {
            background-color: #990000;
        }
        .header {
            font-weight: bold;
            color: #cc0000;
        }
    </style>
</head>

<body class="container py-5">

    <div class="card shadow p-4">
        <h3 class="header mb-4">
            <i class="fa-solid fa-user-pen"></i> Edit Data Mahasiswa
        </h3>

        <form action="edit_process.php" method="post">

            <input type="hidden" name="no" value="<?php echo $no; ?>">

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <div class="input-group">
                    <span class="input-group-text bg-danger text-white"><i class="fa-solid fa-hashtag"></i></span>
                    <input type="text" class="form-control" name="nim" value="<?php echo $nim; ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <div class="input-group">
                    <span class="input-group-text bg-danger text-white"><i class="fa-solid fa-user"></i></span>
                    <input type="text" class="form-control" name="nama" value="<?php echo $nama; ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Umur</label>
                <div class="input-group">
                    <span class="input-group-text bg-danger text-white"><i class="fa-solid fa-child"></i></span>
                    <input type="text" class="form-control" name="umur" value="<?php echo $umur; ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <div class="input-group">
                    <span class="input-group-text bg-danger text-white"><i class="fa-solid fa-venus-mars"></i></span>
                    <select class="form-select" name="jeniskelamin">
                        <option value="laki-laki" <?php if($jeniskelamin=='laki-laki') echo "selected"; ?>>Laki-Laki</option>
                        <option value="perempuan" <?php if($jeniskelamin=='perempuan') echo "selected"; ?>>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Asal Sekolah</label>
                <div class="input-group">
                    <span class="input-group-text bg-danger text-white"><i class="fa-solid fa-school"></i></span>
                    <input type="text" class="form-control" name="asalsekolah" value="<?php echo $asalsekolah; ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-danger mt-3 w-100">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
            </button>

            <a href="index.php" class="btn btn-secondary mt-3 w-100">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>

        </form>
    </div>

</body>
</html>
