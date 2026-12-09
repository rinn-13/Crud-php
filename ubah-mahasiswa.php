<?php

session_start();
//membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('login dulu');
        document.location.href = 'login.php';
    </script>";
    exit;
}

$title = "Ubah  Mahasiswa";

include 'layout/header.php';

if (isset($_POST['ubah'])) {
   if (update_mahasiswa($_POST) > 0) {
      echo "<script>
         alert('Data mahasiswa berhasil diubah');
         document.location.href = 'mahasiswa.php';
      </script>";
   } else {
      echo "<script>
         alert('Data mahasiswa gagal diubah');
         document.location.href = 'mahasiswa.php';
      </script>";
   }
}

//ambil id mahasiswa dari url
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

//query ambil daata mahassiwa
$mahasiswa = query("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
?>    
    
<div class="container mt-5">
    <h1>Ubah Mahasiswa</h1>
    <hr>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
        <input type="hidden" name="fotoLama" value="<?= $mahasiswa['foto']; ?>">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama mahasiswa..." required value="<?= $mahasiswa['nama']; ?>">
        </div>
        <div class="row">
            <div class="mb-3 col-6">
                <label for="prodi" class="form-label">Program Studi</label>
                <select class="form-select" id="prodi" name="prodi" required>
                    <?php $prodi = $mahasiswa['prodi']; ?>
                    <option value="">-- Pilih Prodi --</option>
                    <option value="Teknik Informatika" <?= $prodi == 'Teknik Informatika' ? 'selected' : ''; ?>>Teknik Informatika</option>
                    <option value="Teknik Mesin" <?= $prodi == 'Teknik Mesin' ? 'selected' : ''; ?>>Teknik Mesin</option>
                    <option value="Teknik Listrik" <?= $prodi == 'Teknik Listrik' ? 'selected' : ''; ?>>Teknik Listrik</option>
                </select>
            </div>
            <div class="mb-3 col-6">
                <label for="jk" class="form-label">Jenis Kelamin</label>
                <select class="form-select" id="jk" name="jk" required>
                    <?php $jk = $mahasiswa['jk']; ?>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" <?= $jk == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                    <option value="Perempuan" <?= $jk == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="telepon" class="form-label">Telepon</label>
                <input type="text" class="form-control" id="telepon" name="telepon" placeholder="Telepon..." required value="<?= $mahasiswa['telepon']; ?>">
            </div>
             <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea name="alamat" id="alamat"><?= $mahasiswa['alamat']; ?></textarea>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Email..." required value="<?= $mahasiswa['email']; ?>">
            </div>
            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input type="file" class="form-control" id="foto" name="foto" placeholder="Foto...">
                <p>
                    <small>Gambar sebelumnya : </small>
                </p>
                <img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="<?= $mahasiswa['nama']; ?>" width="100px">
            </div>
        </div>
        <input type="submit" name="ubah" class="btn btn-primary" style="float: right;">
    </form>
</div>

<?php include 'layout/footer.php'; ?> 