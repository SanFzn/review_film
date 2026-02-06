<?php
include "../koneksi.php";
session_start();

if (!isset($_SESSION['username'])) {
    echo "<script>
            alert('Silahkan Login terlebih dahulu!');
            window.location.href='../login.php';
            </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"/>
    <title>Film</title>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            margin-bottom: 30px;
            background: #343a40;
        }
    </style>
</head>
<body>
    <!-- NavBar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
      <div class="container">
        <a class="navbar-brand" href="index.php"><b>Review Film</b></a>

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

    <!--  -->
    <div class="container">
        <h1>Daftar Kategori Film</h1>
        <!-- tamabah film -->
        <a href="tambah_film.php" class="btn btn-dark">
            <i class="bi bi-plus-circle me-1"></i> Tambah Film
        </a>
        <br><br>

        <?php
        // Pagination Settings
        $limit = 8;
        $page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $start = ($page - 1) * $limit;

        // Total Data
        $countResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM film");
        $totalData = mysqli_fetch_assoc($countResult)['total'];
        $totalPages = ceil($totalData / $limit);

        // Ambil data
        $result = mysqli_query($conn, "SELECT * FROM film ORDER BY id_film DESC LIMIT $start, $limit");
        ?>

        <div class="row">
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                <div class="card h-100">
                    <?php if($row['poster']) { ?>
                        <img src="img/<?= $row['poster']; ?>" class="card-img-top rounded" alt="<?= $row['judul']; ?>">
                    <?php } else { ?>
                        <div class="no-image"><i class="bi bi-image"></i></div>
                    <?php } ?>

                    <div class="card-body">
                        <h5 class="card-title"><?= $row['judul']; ?></h5>
                        <p class="card-text"><?= $row['id_genre']; ?></p>
                        <p class="card-text"><?= $row['durasi']; ?></p>
                        <p class="card-text"><?= $row['tahun_rilis']; ?></p>
                        <p class="card-text"><?= $row['sutradara']; ?></p>
                        <p class="card-text"><?= $row['deskripsi']; ?></p>

                        <a href="edit_film.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                        <a href="hapus_film.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</a>
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>

        <!-- PAGINATION -->
        <nav class="mt-4">
            <ul class="pagination justify-content-center">

                <?php if($page > 1): ?>
                <li class="page-item"><a class="page-link" href="?page=<?= $page-1 ?>">« Prev</a></li>
                <?php endif; ?>

                <?php for($i=1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i == $page ? 'active' : '') ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <?php if($page < $totalPages): ?>
                <li class="page-item"><a class="page-link" href="?page=<?= $page+1 ?>">Next »</a></li>
                <?php endif; ?>

            </ul>
        </nav>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>