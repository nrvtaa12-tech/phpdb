<?php
include_once("config.php");

// Jika tombol search ditekan
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $result = mysqli_query($mysqli, 
        "SELECT * FROM mahasiswa_ti 
         WHERE nim LIKE '%$search%' 
         OR nama LIKE '%$search%' 
         OR jeniskelamin LIKE '%$search%' 
         OR asalsekolah LIKE '%$search%'
         ORDER BY no ASC");
} else {
    $result = mysqli_query($mysqli, "SELECT * FROM mahasiswa_ti ORDER BY no ASC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Mahasiswi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{ background:#ffe5e5; font-family:'Poppins',sans-serif; }
.table-wrapper{
    background:white; padding:25px; border-radius:14px;
    border:2px solid #ff4d4d; box-shadow:0 6px 20px rgba(255,0,0,0.15);
}
.btn-merah{ background:#ff3333; color:white; border:none; border-radius:18px; }
.btn-merah:hover{ background:#cc0000; }
.search-box input{
    border-radius:20px; 
    border:2px solid #ff4d4d;
}
.search-box button{
    border-radius:20px; 
    background:#ff4d4d; 
    border:none; 
    color:white;
}
.search-box button:hover{
    background:#cc0000;
}
</style>
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-danger">
            <i class="fa-solid fa-users"></i> Data Mahasiswi
        </h3>
        <a href="add.php" class="btn btn-merah">
            <i class="fa-solid fa-user-plus"></i> Tambah Data
        </a>
    </div>

    <!-- SEARCH BOX -->
    <form method="GET" class="search-box mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari data..." value="<?php echo $search; ?>">
            <button class="btn"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
        </div>
    </form>

    <div class="table-wrapper">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-danger">
                <tr>
                    <th><i class="fa-solid fa-hashtag"></i> No</th>
                    <th><i class="fa-solid fa-id-card"></i> NIM</th>
                    <th><i class="fa-solid fa-user"></i> Nama</th>
                    <th><i class="fa-solid fa-hourglass-half"></i> Umur</th>
                    <th><i class="fa-solid fa-venus-mars"></i> Jenis Kelamin</th>
                    <th><i class="fa-solid fa-school"></i> Asal Sekolah</th>
                    <th><i class="fa-solid fa-gear"></i> Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $nomor = 1;
            while($data = mysqli_fetch_array($result)) {
                echo "<tr>";
                echo "<td>".$nomor++."</td>";
                echo "<td>".$data['nim']."</td>";
                echo "<td>".$data['nama']."</td>";
                echo "<td>".$data['umur']."</td>";
                echo "<td>".$data['jeniskelamin']."</td>";
                echo "<td>".$data['asalsekolah']."</td>";

                echo "<td>
                        <a href='show.php?no=$data[no]' class='btn btn-info btn-sm mb-1'>
                            <i class='fa-solid fa-eye'></i> Lihat
                        </a>
                        <a href='edit.php?no=$data[no]' class='btn btn-warning btn-sm mb-1'>
                            <i class='fa-solid fa-pen-to-square'></i> Edit
                        </a>
                        <a href='delete.php?no=$data[no]' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus data ini?\")'>
                            <i class='fa-solid fa-trash'></i> Hapus
                        </a>
                      </td>";
                echo "</tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
