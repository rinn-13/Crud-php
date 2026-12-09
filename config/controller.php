<?php

// fungai menampilkan (read)
function query($query) {
    global $db;
    $result = mysqli_query($db, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

//fungsi menambahkan (create)
function create_barang($post)
{
    global $db;

    $nama = $post['nama'];
    $jumlah = $post['jumlah'];
    $harga = $post['harga'];
    $barcode = rand(100000, 999999);

    $query = "INSERT INTO barang (nama, jumlah, harga, barcode, tanggal)
              VALUES ('$nama', '$jumlah', '$harga','$barcode', NOW())";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi mengubah data barang
function update_barang($post)
{
    global $db;

    $id_barang = $post['id_barang'];
    $nama = $post['nama'];
    $jumlah = $post['jumlah'];
    $harga = $post['harga'];

//query ubah data
    $query = "UPDATE barang SET
              nama = '$nama',
              jumlah = '$jumlah',
              harga = '$harga'
              WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}   

//fungsi hapus data barang

function delete_barang($id_barang)
{
    global $db;

    $query = "DELETE FROM barang WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi menambahkan data mahasiswa
function create_mahasiswa($post)
{
    global $db;

    $nama = strip_tags($post['nama']);
    $prodi = strip_tags($post['prodi']);
    $jk = strip_tags($post['jk']);
    $telepon = strip_tags($post['telepon']);
    $alamat = mysqli_real_escape_string($db, strip_tags($post['alamat'], '<p><br><strong><em><u><ul><ol><li><img><a>'));
    $email = strip_tags($post['email']);
    $foto = upload_file($_FILES['foto']);

    //cek upload file
    if (!$foto) {
        return false;
    }

    //query tambah data
       $query = "INSERT INTO mahasiswa (nama, prodi, jk, telepon, alamat, email, foto)
              VALUES ('$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi upload file
function upload_file($file)
{
    $nama_file = $file['name'];
    $ukuran_file = $file['size'];
    $error = $file['error'];
    $tmp_name = $file['tmp_name'];

    //cek file upload
    $ekstensifilevalid = ['jpg', 'jpeg', 'png'];
    $ekstensifile = explode('.', $nama_file);
    $ekstensifile = strtolower(end($ekstensifile));

    //cek format file
    if (!in_array($ekstensifile, $ekstensifilevalid)) {
        echo "<script>
                alert('Format file tidak valid.');
                document.location.href = 'tambah-mahasiswa.php';
              </script>";
        die();

    //cek ukuran file
    } elseif ($ukuran_file > 2048000) {
        echo "<script>
                alert('Format file tidak valid.');
                document.location.href = 'tambah-mahasiswa.php';
              </script>";
        die();
    }

    //generate nama file baru
    $namafilebaru = uniqid();
    $namafilebaru .= '.';
    $namafilebaru .= $ekstensifile;

    //pindahkan file ke folder tujuan
    move_uploaded_file($tmp_name, 'assets/img/' . $namafilebaru);
    return $namafilebaru;
}

//fungsi hapus data mahasiswa

function delete_mahasiswa($id_mahasiswa)
{
    global $db;

    //ambil foto sesuai id mahasiswa
    $foto = query("SELECT foto FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
    unlink('assets/img/' . $foto['foto']);

    //query hapus data mahasiswa
    $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi mengubah data mahasiswa
function update_mahasiswa($post)
{
    global $db;

    $id_mahasiswa = strip_tags($post['id_mahasiswa']);
    $nama = strip_tags($post['nama']);
    $prodi = strip_tags($post['prodi']);
    $jk = strip_tags($post['jk']);
    $telepon = strip_tags($post['telepon']);
    $alamat = mysqli_real_escape_string($db, strip_tags($post['alamat'], '<p><br><strong><em><u><ul><ol><li><img><a>'));
    $email = strip_tags($post['email']);

    //cek upload foto baru
    if ($_FILES['foto']['error'] === 4) {
        $foto = $post['fotoLama'];
    } else {
        $foto = upload_file($_FILES['foto']);
    }

    //query ubah data
        $query = "UPDATE mahasiswa SET nama = '$nama', prodi = '$prodi', jk = '$jk', telepon = '$telepon', alamat = '$alamat', email = '$email', foto = '$foto' WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi tambah akun
function create_akun($post)
{
    global $db;

    $nama = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level = strip_tags($post['level']);

    //enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    //query tambah data
    $query = "INSERT INTO akun (nama, username, email, password, level)
              VALUES ('$nama', '$username', '$email', '$password', '$level')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function delete_akun($id_akun)
{
    global $db;

    //query hapus data akun
    $query = "DELETE FROM akun WHERE id_akun = $id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi ubah akun
function update_akun($post)
{
    global $db;

    $id_akun = strip_tags($post['id_akun']);
    $nama = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level = strip_tags($post['level']);

    //enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    //query ubah data
    $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', password = '$password', level = '$level' WHERE id_akun = $id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}