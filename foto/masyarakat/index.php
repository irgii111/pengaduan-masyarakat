<?php
  include 'layout/header.php';
?>

<!-- CONTENT -->
<div class="container"style="margin-top:80px;">
  <div class="row">
    <div class="col">
        <div id="carouselExample" class="carousel slide">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="img/pengaduan.jpg" class="d-block w-100" alt="...">
              </div>
              <div class="carousel-item">
                <img src="img/pengaduan1.jpg" class="d-block w-100" alt="...">
              </div>
              <div class="carousel-item">
                <img src="img/pengaduan2.jpg" class="d-block w-100" alt="...">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
      <!-- CAROUSEL -->
      <h2 class="text-center mt-4"><b>SELAMAT DATANG <br>
              " <?php echo $_SESSION['nama']; ?> "
              <br> DI SISTEM LAPORAN PENGADUAN MASYARAKAT</b></h2>
    </div>
  </div>
</div>

<!-- TEXT -->
<div class="container">
  <div class="row">
    <div class="col my-4 text-center">
      
    </div>
  </div>

  <div class="row">
    <div class="col">
      <p>isii</p>
    </div>
  </div>
</div>
</div>

<?php
  include 'layout/footer.php';
?>