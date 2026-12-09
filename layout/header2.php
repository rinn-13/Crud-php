<?php

include 'config/app.php';

?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
    <!-- asset fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!--load ckeditor cdn -->
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
   
    <title><?= $title; ?></title>
  </head>
  <body>
    <div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">CRUD</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if ($_SESSION['level'] == 1 or $_SESSION['level'] == 2) : ?>
        <li class="nav-item">
          <a class="nav-link" href="index">Barang</a>
        </li>
        <?php endif; ?>
        <?php if ($_SESSION['level'] == 1 or $_SESSION['level'] == 3) : ?>
        <li class="nav-item">
          <a class="nav-link" href="mahasiswa">Mahasiswa</a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
          <a class="nav-link" href="crud-modal">Akun</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout" onclick="return confirm('Yakiin ingin keluar.?')">Keluar</a>
        </li>

      </ul>
    </div>
    <div>
       <a class="navbar-brand" href="#"><?= $_SESSION['nama']; ?></a>
    </div>
  </div>
</nav>
    </div>