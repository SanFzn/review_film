<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"/>
    <title>Beranda</title>
    <style>
      .card {
          transition: transform 0.3s;
      }
      .card:hover {
          transform: translateY(-5px);
          box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
      }
      .card-img-top {
          border-bottom: 1px solid #dee2e6;
      }
      .no-image {
          background: linear-gradient(45deg, #f8f9fa, #e9ecef);
      }
      .badge {
          font-size: 0.8em;
      }
    </style>
</head>
<body>
    <?php
    include '../koneksi.php';
    session_start();

    if (!isset($_SESSION['username'])) {
        echo "<script>
                alert('Silahkan Login terlebih dahulu!');
                window.location.href='login.php';
                </script>";
    }
    ?>

    <!-- NavBar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
      <div class="container">
        <a class="navbar-brand" href="index.php">Review Film</a>

        <button
          class="navbar-toggler"
          type="button"
          data-toggle="collapse"
          data-target="#navbarSupportedContent"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.php">Beranda</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="film.php">Film</a>
            </li>
            <li class="nav-item dropdown">
              <a
                class="nav-link dropdown-toggle"
                href="#"
                id="navbarDropdown"
                data-toggle="dropdown"
              >
                Genre
              </a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="action.php">Action</a>
                <a class="dropdown-item" href="comedy.php">Comedy</a>
                <a class="dropdown-item" href="horror.php">Horror</a>
                <a class="dropdown-item" href="romance.php">Romance</a>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="profil.php">Profil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../logout.php">
                    Logout (<?= $_SESSION['username']; ?>)
                </a>
            </li>
          </ul>

          <form class="form-inline my-2 my-lg-0">
            <div class="input-group">
              <input
                class="form-control"
                type="search"
                placeholder="Cari Film"
              />
              <div class="input-group-append">
                <button class="btn btn-outline-primary" type="submit">
                  <i class="fas fa-search"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </nav>

    <!-- daftar film -->
     <div class="container">
        <h4 class="mt-4 mb-3">Daftar Film populer</h4>
     </div>

     <!-- ambil data -->
      <?php
      // Ganti query dengan prepared statement
      $stmt = $conn->prepare("SELECT * FROM film ORDER BY id_film DESC");
      $stmt->execute();
      $result = $stmt->get_result();

      // Atau minimal gunakan mysqli_real_escape_string
      $result = mysqli_query($conn, "SELECT * FROM film ORDER BY id_film DESC");
      ?>

    <div class="row">
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if($row['poster'] && file_exists('img/' . $row['poster'])) { ?>
                        <img src="img/<?= htmlspecialchars($row['poster']); ?>" 
                            class="card-img-top" 
                            alt="<?= htmlspecialchars($row['judul']); ?>"
                            style="height: 300px; object-fit: cover;">
                    <?php } else { ?>
                        <div class="no-image d-flex align-items-center justify-content-center" 
                            style="height: 300px; background-color: #f8f9fa;">
                            <i class="fas fa-film fa-3x text-secondary"></i>
                        </div>
                    <?php } ?>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($row['judul']); ?></h5>
                        
                        <!-- Badge untuk genre -->
                        <p class="card-text">
                            <span class="badge badge-primary mb-2">
                                <?= htmlspecialchars($row['id_genre']); ?>
                            </span>
                        </p>
                        
                        <!-- Informasi singkat -->
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-clock"></i> <?= htmlspecialchars($row['durasi']); ?> |
                                <i class="fas fa-calendar"></i> <?= htmlspecialchars($row['tahun_rilis']); ?>
                            </small>
                        </div>
                        
                        <!-- Deskripsi dipotong -->
                        <p class="card-text flex-grow-1">
                            <?= substr(htmlspecialchars($row['deskripsi']), 0, 100); ?>...
                        </p>
                        
                        <!-- Tombol aksi -->
                        <div class="d-flex justify-content-between mt-auto">
                            <a href="detail_film.php?id=<?= $row['id_film']; ?>" 
                              class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <a href="edit_film.php?id=<?= $row['id_film']; ?>" 
                              class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="hapus_film.php?id=<?= $row['id_film']; ?>" 
                              onclick="return confirm('Yakin hapus data ini?')" 
                              class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

     <!-- review film -->
    <div class="container">
        <h4 class="mt-4 mb-3">Review Film Terbaru</h4>
    </div>

    <!-- footer -->
    <footer class="text-white pt-5 pb-3 bg-dark">
        <div class="container">
            <div class="row">
            <!-- Tentang Kami -->
            <div class="col-md-4 mb-4">
                <h5 class="mb-3">Tentang Review Film</h5>
                <p>
                
                </p>
                <div class="social-icons">
                <a href="#" class="text-white mr-3"
                    ><i class="fab fa-facebook mx-2"></i
                ></a>
                <a href="#" class="text-white mr-3"
                    ><i class="fab fa-instagram mx-2"></i
                ></a>
                <a href="#" class="text-white mr-3"
                    ><i class="fab fa-twitter mx-2"></i
                ></a>
                <a href="#" class="text-white"
                    ><i class="fab fa-tiktok mx-2"></i
                ></a>
                </div>
            </div>

            <!-- Link Cepat -->
            <div class="col-md-2 mb-4">
                <h5 class="mb-3">Link Cepat</h5>
                <ul class="list-unstyled">
                <li><a href="index.php" class="text-white">Beranda</a></li>
                <li><a href="film.php" class="text-white">Film</a></li>
            </div>

            <hr class="bg-dark" />
            <div class="row">
            <div class="col-md-6">
                <p class="mb-0">2050 . All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-right">
                <a href="#" class="text-white mr-3">Kebijakan Privasi</a>
                <a href="#" class="text-white">Syarat & Ketentuan</a>
            </div>
            </div>
        </div>
    </footer>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>