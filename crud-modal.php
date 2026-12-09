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

$title = "Data Akun";

include 'layout/header.php'; 

$query = "SELECT * FROM akun";
$data_akun = query($query);

//tampil data berdasarkan user login
$id_akun = $_SESSION['id_akun'];
$data_bylogin = query("SELECT * FROM akun WHERE id_akun = $id_akun");


//jika tombol tambah ditekan
if (isset($_POST['tambah'])) {
    if (create_akun($_POST) > 0) {
        echo "<script>
            alert('Data akun berhasil ditambahkan');
            document.location.href = 'crud-modal.php';
        </script>";
    } else {
        echo "<script>
            alert('Data akun gagal ditambahkan');
            document.location.href = 'crud-modal.php';
        </script>";
    }
}

//jika tombol ubah ditekan
if (isset($_POST['ubah'])) {
    if (update_akun($_POST) > 0) {
        echo "<script>
            alert('Data akun berhasil diubah');
            document.location.href = 'crud-modal.php';
        </script>";
    } else {
        echo "<script>
            alert('Data akun gagal diubah');
            document.location.href = 'crud-modal.php';
        </script>";
    }
}

?>    
    
    <div class="container mt-5">
    <h1>Data Akun</h1>
    <hr>
    <?php if ($_SESSION['level'] == 1) : ?>
        <button type="button" class="btn btn-primary mb-1" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah</button>
    <?php endif; ?>
    <table class="table table-bordered table-striped mt-3"id="table">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Nama</th>
                <th scope="col">Username</th>
                <th scope="col">Email</th>
                <th scope="col">Password</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <!-- tampil seluruh data-->
            <?php if ($_SESSION['level'] == 1) : ?>
            <?php foreach ($db->query($query) as $akun) : ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $akun['nama']; ?></td>
                    <td><?php echo $akun['username']; ?></td>
                    <td><?php echo $akun['email']; ?></td>
                    <td>Password Terenkripsi</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-success mb-1" data-bs-toggle="modal" data-bs-target="#modalUbah<?= $akun['id_akun'] ?>">ubah</button>
                        <button type="button" class="btn btn-danger mb-1" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $akun['id_akun'] ?>">hapus</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php else : ?>
            <!--- tampil data berdasarkan user login-->
            <?php foreach ($data_bylogin as $akun) : ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $akun['nama']; ?></td>
                    <td><?php echo $akun['username']; ?></td>
                    <td><?php echo $akun['email']; ?></td>
                    <td>Password Terenkripsi</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-success mb-1" data-bs-toggle="modal" data-bs-target="#modalUbah<?= $akun['id_akun'] ?>">ubah</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        </table>
    </div>

    <!-- Modal tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Akun</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="post" id="formTambah">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" class="form-control" required minlength="6">
            </div>
            <div class="mb-3">
                <label for="level" class="form-label">Level</label>
                <select id="level" name="level" class="form-control" required>
                    <option value="">--Pilih Level--</option>
                    <option value="1">Admin</option>
                    <option value="2">Operator Barang</option>
                    <option value="3">Operator Mahasiswa</option>
                </select>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
        <button type="submit" name="tambah" form="formTambah" class="btn btn-primary">Tambah</button>
      </div>
    </div>
  </div>
</div>

<?php foreach ($data_akun as $akun) : ?>
     <!-- Modal hapus -->
    <div class="modal fade" id="modalHapus<?= $akun['id_akun'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
         <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="exampleModalLabel">Hapus Akun</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Yakin Ingin Menghapus Data Akun : <?= $akun['nama'] ?> .?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <a href="hapus-akun.php?id_akun=<?= $akun['id_akun'] ?>" class="btn btn-danger">Hapus</a>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?php foreach ($data_akun as $akun) : ?>
     <!-- Modal Ubah -->
<div class="modal fade" id="modalUbah<?= $akun['id_akun'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="exampleModalLabel">Ubah Akun</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       <form action="" method="post" id="formUbah<?= $akun['id_akun'] ?>">
    <input type="hidden" name="id_akun" value="<?= $akun['id_akun'] ?>">
    <div class="mb-3">
                <label for="nama<?= $akun['id_akun'] ?>" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama<?= $akun['id_akun'] ?>" name="nama" value="<?= $akun['nama'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="username<?= $akun['id_akun'] ?>" class="form-label">Username</label>
                <input type="text" class="form-control" id="username<?= $akun['id_akun'] ?>" name="username" class="form-control" value="<?= $akun['username'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="email<?= $akun['id_akun'] ?>" class="form-label">Email</label>
                <input type="email" class="form-control" id="email<?= $akun['id_akun'] ?>" name="email" class="form-control" value="<?= $akun['email'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="password<?= $akun['id_akun'] ?>">Password <small>(Masukkan Password baru/lama)</small></label>
                <input type="password" class="form-control" id="password<?= $akun['id_akun'] ?>" name="password" class="form-control" required minlength="6">
            </div>

            <?php if ($_SESSION['level'] == 1): ?>
            <div class="mb-3">
                <label for="level" class="form-label">Level</label>
                <select id="level" name="level" class="form-control" required>
                    <?php $level = $akun['level']; ?>
                    <option value="1" <?= $level == '1' ? 'selected' : ''; ?>>Admin</option>
                    <option value="2" <?= $level == '2' ? 'selected' : ''; ?>>Operator Barang</option>
                    <option value="3" <?= $level == '3' ? 'selected' : ''; ?>>Operator Mahasiswa</option>
                </select>
            </div>
            <?php else : ?>
                <input type="hidden" name="level" value="<?= $akun['level']; ?>">
            <?php endif; ?>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
        <button type="submit" name="ubah" form="formUbah<?= $akun['id_akun'] ?>" class="btn btn-success">Ubah</button>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?php include 'layout/footer.php'; ?>