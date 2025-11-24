<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Kampus CRUD</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">


        <!-- Menu Kampus -->
        <li class="nav-item">
          <a class="nav-link" href="<?php echo $base_url?>">Data Kampus</a>
        </li>

        <!-- Menu Prodi -->
        <li class="nav-item">
          <a class="nav-link" href="<?php echo $base_url?>/prodi/index.php">Data Prodi</a>
        </li>

        <!-- Menu Profile  -->
        <li class="nav-item">
          <a class="nav-link" href="<?php echo $base_url?>/profile/index.php"
          >Profile Mahasiswa</a>
        </li>

      </ul>
    </div>
  </div>
</nav>