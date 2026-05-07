<?php
session_start();
include 'koneksi.php';

// KODE BARU: Mengambil jumlah data
 $jml_siswa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM siswa"));
 $jml_kelas = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kelas"));
 $jml_akun  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM akun"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>SMKN 4 Bogor</title>
  <meta content="Website resmi SMKN 4 Bogor - Data Siswa, Eskul, dan Informasi Sekolah" name="description">
  <meta content="SMKN 4 Bogor, data siswa, eskul, biodata siswa" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/logo.jpg" rel="icon">
  <link href="assets/img/logo.jpg" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: iPortfolio
  * Template URL: https://bootstrapmade.com/iportfolio-bootstrap-portfolio-websites-template/
  * Updated: Jun 29 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header dark-background d-flex flex-column">
    <i class="header-toggle d-xl-none bi bi-list"></i>

    <div class="profile-img">
      <img src="assets/img/logo.jpg" alt="Logo SMKN 4 Bogor" class="img-fluid rounded-circle">
      <h1 class="text-light"><a href="index.php"></a></h1>
    </div>

    <a href="login.php" class="logo d-flex align-items-center justify-content-center">
      <h1 class="sitename">SMKN 4 Bogor</h1>
    </a>

    <div class="social-links text-center">
      <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
      <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
      <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
      <a href="#" class="google-plus"><i class="bi bi-skype"></i></a>
      <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
    </div>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="#hero" class="active"><i class="bi bi-house navicon"></i>Beranda</a></li>
        <li><a href="#Ekstrakulikuler"><i class="bi bi-person navicon"></i>Ekstrakulikuler</a></li>
        <li><a href="#DataSiswa"><i class="bi bi-file-earmark-text navicon"></i> Data Siswa</a></li>
        <li><a href="#Galeri"><i class="bi bi-images navicon"></i> Galeri</a></li>
        <li><a href="#services"><i class="bi bi-hdd-stack navicon"></i> Program Unggulan</a></li>
        <li class="dropdown"><a href="#"><i class="bi bi-menu-button navicon"></i> <span>Data</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <?php if(isset($_SESSION['status']) && $_SESSION['status'] == "login"): ?>
              <li><a href="backend/data_kelas.php">Data Kelas</a></li>
              <li><a href="backend/data_siswa.php">Data Siswa</a></li>
              <?php if($_SESSION['level'] == 3): ?>
                <li><a href="backend/data_akun.php">Data Akun</a></li>
              <?php endif; ?>
            <?php else: ?>
              <li><a href="login.php">Login untuk Akses Data</a></li>
            <?php endif; ?>
          </ul>
        </li>
        <li><a href="#contact"><i class="bi bi-envelope navicon"></i> Kontak</a></li>
        <?php if(isset($_SESSION['status']) && $_SESSION['status'] == "login"): ?>
          <li>
            <a href="logout.php" class="nav-link">
              <i class="bi bi-box-arrow-right"></i> <span>Logout (<?php echo $_SESSION['nama']; ?>)</span>
            </a>
          </li>
        <?php else: ?>
          <li><a href="login.php"><i class="bi bi-box-arrow-in-right navicon"></i> Login</a></li>
        <?php endif; ?>
      </ul>
    </nav>

  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">
      <img src="assets/img/smkn4bogor.jpg" alt="foto SMKN 4 Bogor" data-aos="fade-in" class="">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <h2>Website resmi SMKN 4 Bogor </h2> <br> 
        <p>Sekolah <span class="typed" data-typed-items="Menengah Kejuruan, Berintegritas, Berakreditas A, Teknik"></span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
      </div>
    </section><!-- /Hero Section -->

    <!-- Ekstrakulikuler Section (Point 4) -->
    <section id="Ekstrakulikuler" class="Ekstrakulikuler section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Ekstrakulikuler</h2>
        <p>SMKN 4 Bogor menyediakan beragam pilihan kegiatan ekstrakurikuler
            yang tidak hanya mengasah minat dan bakat, tetapi juga mendukung
            pengembangan kompetensi kejuruan para siswanya.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 justify-content-center">
          <div class="col-lg-4">
            <img src="assets/img/eskul.jpeg" class="img-fluid" alt="Kegiatan Ekstrakulikuler SMKN 4 Bogor">
          </div>
          <div class="col-lg-8 content">
            <h4><strong>Daftar kegiatan ekstrakurikuler di SMKN 4 Bogor:</strong></h4> <br>
            <div class="row">
              <div class="col-lg-6">
                <ul>
                  <li><i class="bi bi-chevron-right"></i> <strong>MPK</strong> <span>(Majelis Perwakilan Kelas)</span></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>OSIS</strong> <span>(Organisasi Siswa Intra Sekolah)</span></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>PMR</strong> <span>(Palang Merah Remaja)</span></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>PRAMUKA</strong> <span>(Praja Muda Karana)</span></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>Bola Voli</strong></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>Bola Basket</strong></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>Futsal</strong></li>
                </ul>
              </div>
              <div class="col-lg-6">
                <ul>
                  <li><i class="bi bi-chevron-right"></i> <strong>PASKIBRA</strong> <span>(Pasukan Pengibar Bendera)</span></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>ROHIS</strong> <span>(Rohani Islam)</span></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>DMV</strong> <span>(Desain Media Visual)</span></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>Pencak Silat</strong></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>Seni Tari</strong></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>Seni Musik</strong></li> <br>
                  <li><i class="bi bi-chevron-right"></i> <strong>Seni Suara</strong></li> <br>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Ekstrakulikuler Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-3 col-md-6">
            <div class="stats-item">
              <i class="bi bi-emoji-smile"></i>
              <span data-purecounter-start="0" data-purecounter-end="<?php echo $jml_siswa > 0 ? $jml_siswa : 1115; ?>" data-purecounter-duration="1" class="purecounter"></span>
              <p><strong>Jumlah Siswa</strong></p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stats-item">
              <i class="bi bi-journal-richtext"></i>
              <span data-purecounter-start="0" data-purecounter-end="60" data-purecounter-duration="1" class="purecounter"></span>
              <p><strong>Jumlah Guru</strong></p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stats-item">
              <i class="bi bi-headset"></i>
              <span data-purecounter-start="0" data-purecounter-end="4" data-purecounter-duration="1" class="purecounter"></span>
              <p><strong>Kompetensi Keahlian</strong> </p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stats-item">
              <i class="bi bi-people"></i>
              <span data-purecounter-start="0" data-purecounter-end="50" data-purecounter-duration="1" class="purecounter"></span>
              <p><strong>Prestasi</strong></p>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Stats Section -->

    <!-- Skills Section -->
    <section id="skills" class="skills section light-background">
      <div class="container section-title" data-aos="fade-up">
        <h2>Kompetensi Keahlian</h2>
        <p>SMKN 4 Bogor memiliki beberapa program keahlian unggulan yang dirancang sesuai kebutuhan dunia industri.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row skills-content skills-animation">
          <div class="col-lg-6">
            <div class="progress">
              <span class="skill"><span>Pengembangan Perangkat Lunak dan Gim</span> <i class="val">90%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
            <div class="progress">
              <span class="skill"><span>Teknik Komputer dan Jaringan</span> <i class="val">85%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
            <div class="progress">
              <span class="skill"><span>Teknik Kendaraan Ringan Otomotif</span> <i class="val">85%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="progress">
              <span class="skill"><span>Teknik Pengelasan dan Fabrikasi Logam</span> <i class="val">80%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Skills Section -->

    <!-- Data Siswa Section (Point 5) -->
    <section id="DataSiswa" class="about section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Data Siswa</h2>
        <p>Biodata seluruh siswa SMKN 4 Bogor yang terdaftar dalam sistem informasi sekolah.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead class="table-dark">
              <tr>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Jenis Kelamin</th>
                <th>Kelas</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = mysqli_query($conn, "SELECT s.*, k.nama_kelas 
                                          FROM siswa s 
                                          LEFT JOIN kelas k ON s.id_kelas = k.id_kelas 
                                          ORDER BY s.nis ASC");
              while($d = mysqli_fetch_array($sql)){
              ?>
              <tr>
                <td><?php echo $d['nis']; ?></td>
                <td><?php echo $d['namasiswa']; ?></td>
                <td>
                  <span class="badge bg-<?php echo $d['jk'] == 'L' ? 'info' : 'danger'; ?>">
                    <?php echo $d['jk'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                  </span>
                </td>
                <td><?php echo $d['nama_kelas'] ?? '-'; ?></td>
                <td><?php echo $d['alamat']; ?></td>
                <td><?php echo date('d-m-Y', strtotime($d['tanggallahir'])); ?></td>
              </tr>
              <?php } ?>
              <?php if(mysqli_num_rows($sql) == 0) : ?>
              <tr>
                <td colspan="6" class="text-center py-3 text-muted">Belum ada data siswa</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section><!-- /Data Siswa Section -->

    <!-- Galeri Section (Point 6) -->
    <section id="Galeri" class="portfolio section light-background">
      <div class="container section-title" data-aos="fade-up">
        <h2>Galeri & Karakteristik Sekolah</h2>
        <p>Informasi mengenai karakteristik SMKN 4 Bogor meliputi lingkungan sekolah, jumlah siswa, dan jumlah guru yang mendukung proses pembelajaran.</p>
      </div>
      
      <!-- Info Karakteristik Sekolah -->
      <div class="container mb-5" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body text-center p-4">
                <i class="bi bi-tree fs-1 text-success mb-3"></i>
                <h5>Lingkungan Sekolah</h5>
                <p class="text-muted">SMKN 4 Bogor memiliki lingkungan sekolah yang asri dan nyaman untuk belajar, dilengkapi dengan fasilitas taman dan area hijau yang terawat. Lokasi sekolah berada di kawasan yang strategis di Kota Bogor Selatan.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body text-center p-4">
                <i class="bi bi-people-fill fs-1 text-primary mb-3"></i>
                <h5>Jumlah Siswa</h5>
                <p class="text-muted">Saat ini SMKN 4 Bogor memiliki <strong><?php echo $jml_siswa; ?> siswa</strong> yang tersebar di berbagai kelas dan kompetensi keahlian. Setiap tahun, sekolah menerima pendaftaran baru dari lulusan SMP/MTs.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body text-center p-4">
                <i class="bi bi-person-badge fs-1 text-warning mb-3"></i>
                <h5>Jumlah Guru</h5>
                <p class="text-muted">SMKN 4 Bogor didukung oleh <strong>60 guru profesional</strong> yang kompeten di bidangnya, termasuk guru produktif yang memiliki pengalaman industri dan sertifikasi kompetensi.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Galeri Foto -->
      <div class="container">
        <h4 class="text-center mb-4 fw-bold">Dokumentasi Kegiatan</h4>
        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
          <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">Semua</li>
            <li data-filter=".filter-app">Kokurikuler</li>
            <li data-filter=".filter-product">Prestasi Murid</li>
            <li data-filter=".filter-branding">Prestasi Ekstrakulikuler</li>
            <li data-filter=".filter-books">PTN</li>
          </ul>

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
              <div class="portfolio-content h-100">
                <img src="assets/img/portfolio/p1.jpg" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4>Kegiatan kokulikuler KR4BAT dhuha dan tadarus</h4>
                  <p>Kokulikuler</p>
                  <a href="assets/img/portfolio/p1.jpg" title="Kegiatan kokulikuler KR4BAT dhuha dan tadarus" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
              <div class="portfolio-content h-100">
                <img src="assets/img/portfolio/PRESTASI1" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4>Meraih medali pada kejuaraan pencak silat</h4>
                  <p>Prestasi murid</p>
                  <a href="assets/img/portfolio/PRESTASI1" title="Meraih medali pada kejuaraan pencak silat" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
              <div class="portfolio-content h-100">
                <img src="assets/img/portfolio/ptn1.jpg" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4>Siswa siswi yang diterima di perguruan tinggi 2026</h4>
                  <p>PTN 2026</p>
                  <a href="assets/img/portfolio/ptn1.jpg" title="Siswa siswi yang diterima di perguruan tinggi 2026" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-books">
              <div class="portfolio-content h-100">
                <img src="assets/img/portfolio/ko2.jpg" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4>Kegiatan Kokulikuler KR4BAT bebersih dan pelestarian lingkungan</h4>
                  <p>Kokulikuler</p>
                  <a href="assets/img/portfolio/ko2.jpg" title="Kegiatan Kokulikuler KR4BAT bebersih dan pelestarian lingkungan" data-gallery="portfolio-gallery-book" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
              <div class="portfolio-content h-100">
                <img src="assets/img/portfolio/pres4.jpg" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4>Mengikuti festival pelajar unggulan</h4>
                  <p>Prestasi murid</p>
                  <a href="assets/img/portfolio/pres4.jpg" title="Mengikuti festival pelajar unggulan" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
              <div class="portfolio-content h-100">
                <img src="assets/img/portfolio/presk.jpg" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4>Prestasi ekstrakulikuler PRAMUKA</h4>
                  <p>Prestasi ekstrakulikuler</p>
                  <a href="assets/img/portfolio/presk.jpg" title="Prestasi ekstrakulikuler PRAMUKA" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
              <div class="portfolio-content h-100">
                <img src="assets/img/portfolio/ptn3.jpg" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4>Siswa Diterima SNBP politeknik negeri jakarta</h4>
                  <p>PTN 2025</p>
                  <a href="assets/img/portfolio/ptn3.jpg" title="Siswa Diterima SNBP politeknik negeri jakarta" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-books">
              <div class="portfolio-content h-100">
                <img src="assets/img/portfolio/ko3.jpg" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4>Kegiatan Kokulikuler KR4BAT Mengaji</h4>
                  <p>Kokulikuler</p>
                  <a href="assets/img/portfolio/ko3.jpg" title="Kegiatan Kokulikuler KR4BAT Mengaji" data-gallery="portfolio-gallery-book" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
              <div class="portfolio-content h-100">
                <img src="assets/img/portfolio/pres3.jpg" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4>Meraih juara 2</h4>
                  <p>Prestasi murid</p>
                  <a href="assets/img/portfolio/pres3.jpg" title="Meraih Juara 2" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
              <div class="portfolio-content h-100">
                <img src="assets/img/portfolio/pres2.jpg" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4>Prestasi ekstrakulikuler PMR</h4>
                  <p>Prestasi ekstrakulikuler</p>
                  <a href="assets/img/portfolio/pres2.jpg" title="Prestasi ekstrakulikuler PMR" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Galeri Section -->

    <!-- Services Section -->
    <section id="services" class="services section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Program Unggulan</h2>
        <p>SMKN 4 Bogor memiliki berbagai program unggulan yang dirancang untuk mempersiapkan siswa menjadi tenaga terampil.</p>
      </div>
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">
            <div class="icon flex-shrink-0"><i class="bi bi-briefcase"></i></div>
            <div>
              <h4 class="title"><a href="#" class="stretched-link">Laboratorium Komputer</a></h4>
              <p class="description">Fasilitas lab komputer modern dengan jaringan internet cepat untuk mendukung praktik pembelajaran jurusan PPLG dan TJKT.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="icon flex-shrink-0"><i class="bi bi-card-checklist"></i></div>
            <div>
              <h4 class="title"><a href="#" class="stretched-link">Teaching Factory</a></h4>
              <p class="description">Program pembelajaran berbasis produksi nyata dimana siswa bekerja pada proyek industri untuk pengalaman kerja langsung.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="300">
            <div class="icon flex-shrink-0"><i class="bi bi-bar-chart"></i></div>
            <div>
              <h4 class="title"><a href="#" class="stretched-link">Mitra Industri</a></h4>
              <p class="description">Kerjasama dengan puluhan perusahaan ternama untuk magang, rekrutmen langsung, dan pembaruan kurikulum.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="400">
            <div class="icon flex-shrink-0"><i class="bi bi-binoculars"></i></div>
            <div>
              <h4 class="title"><a href="#" class="stretched-link">Bimbingan PTN & Vokasi</a></h4>
              <p class="description">Program intensif persiapan SNBP, SNBT, dan seleksi masuk perguruan tinggi vokasi.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="500">
            <div class="icon flex-shrink-0"><i class="bi bi-brightness-high"></i></div>
            <div>
              <h4 class="title"><a href="#" class="stretched-link">Sertifikasi Kompetensi</a></h4>
              <p class="description">Siswa mendapatkan sertifikat kompetensi resmi dari LSP yang diakui di seluruh Indonesia.</p>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Services Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section light-background">
      <div class="container section-title" data-aos="fade-up">
        <h2>Kata Mereka</h2>
        <p>Apa kata para alumni, guru, dan mitra industri tentang SMKN 4 Bogor.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": { "delay": 5000 },
              "slidesPerView": "auto",
              "pagination": { "el": ".swiper-pagination", "type": "bullets", "clickable": true },
              "breakpoints": {
                "320": { "slidesPerView": 1, "spaceBetween": 40 },
                "1200": { "slidesPerView": 3, "spaceBetween": 1 }
              }
            }
          </script>
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p><i class="bi bi-quote quote-icon-left"></i><span>SMKN 4 Bogor benar-benar membentuk saya menjadi pribadi yang siap kerja.</span><i class="bi bi-quote quote-icon-right"></i></p>
                <img src="assets/img/testimonials/testimonials-1.jpg" class="testimonial-img" alt="">
                <h3>Rizki Putra</h3>
                <h4>Alumni PPLG - Web Developer</h4>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p><i class="bi bi-quote quote-icon-left"></i><span>Mengajar di SMKN 4 Bogor adalah pengalaman yang sangat membanggakan.</span><i class="bi bi-quote quote-icon-right"></i></p>
                <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
                <h3>Ibu Sri Dewi, S.Pd</h3>
                <h4>Guru Produktif PPLG</h4>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p><i class="bi bi-quote quote-icon-left"></i><span>Berkat program bimbingan PTN, saya berhasil diterima di Universitas Indonesia.</span><i class="bi bi-quote quote-icon-right"></i></p>
                <img src="assets/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="">
                <h3>Anisa Rahma</h3>
                <h4>Alumni - Mahasiswa IPB</h4>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p><i class="bi bi-quote quote-icon-left"></i><span>Kualitas siswanya sangat baik, cepat beradaptasi, dan memiliki etos kerja yang tinggi.</span><i class="bi bi-quote quote-icon-right"></i></p>
                <img src="assets/img/testimonials/testimonials-4.jpg" class="testimonial-img" alt="">
                <h3>Budi Santoso</h3>
                <h4>HR Manager - PT Teknologi Nusantara</h4>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p><i class="bi bi-quote quote-icon-left"></i><span>Visi kami adalah mencetak lulusan yang kompeten dan berkarakter.</span><i class="bi bi-quote quote-icon-right"></i></p>
                <img src="assets/img/testimonials/testimonials-5.jpg" class="testimonial-img" alt="">
                <h3>Drs. H. Suparman, M.P</h3>
                <h4>Kepala SMKN 4 Bogor</h4>
              </div>
            </div>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </section><!-- /Testimonials Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Kontak</h2>
        <p>Hubungi kami untuk informasi lebih lanjut mengenai pendaftaran atau kerjasama.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-5">
            <div class="info-wrap">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Alamat</h3>
                  <p>KP. BUNTAR KELURAHAN MUARASARI, Muarasari, Kec. Kota Bogor Selatan, Kota Bogor, Jawa Barat 16137</p>
                </div>
              </div>
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3>Telepon</h3>
                  <p>(0251) 7547381</p>
                </div>
              </div>
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Email</h3>
                  <p>smkn4@smkn4bogor.sch.id</p>
                </div>
              </div>
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.0498396124403!2d106.82211897481996!3d-6.6407333933537815!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c8b16ee07ef5%3A0x14ab253dd267de49!2sSMK%20Negeri%204%20Bogor%20(Nebrazka)!5e0!3m2!1sid!2sid!4v1777020739549!5m2!1sid!2sid" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
          <div class="col-lg-7">
            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              <div class="row gy-4">
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Nama Lengkap</label>
                  <input type="text" name="name" id="name-field" class="form-control" required="">
                </div>
                <div class="col-md-6">
                  <label for="email-field" class="pb-2">Email</label>
                  <input type="email" class="form-control" name="email" id="email-field" required="">
                </div>
                <div class="col-md-12">
                  <label for="subject-field" class="pb-2">Subjek</label>
                  <input type="text" class="form-control" name="subject" id="subject-field" required="">
                </div>
                <div class="col-md-12">
                  <label for="message-field" class="pb-2">Pesan</label>
                  <textarea class="form-control" name="message" rows="10" id="message-field" required=""></textarea>
                </div>
                <div class="col-md-12 text-center">
                  <div class="loading">Mengirim...</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Pesan Anda telah berhasil dikirim. Terima kasih!</div>
                  <button type="submit">Kirim Pesan</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer position-relative light-background">
    <div class="container">
      <div class="copyright text-center ">
        <p>© <span>2026</span> <strong class="px-1 sitename">SMKN 4 Bogor</strong> <span>Seluruh Hak Dilindungi</span></p>
      </div>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/typed.js/typed.umd.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>
</html>