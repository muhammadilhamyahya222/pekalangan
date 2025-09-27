<?php
session_start();
if (!isset($_SESSION['user'])) {
  // jika user belum login
  header('Location: ../login');
  exit();
}
?>

<?php include_once('data-index.php');?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Data Warga - Admin</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="../../vendors/feather/feather.css">
  <link rel="stylesheet" href="../../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="../../vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="../../vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="../../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" type="../../text/css" href="../../js/select.dataTables.min.css">
  <link href="https://cdn.materialdesignicons.com/5.4.55/css/materialdesignicons.min.css" rel="stylesheet">

  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="../../css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="../../images/favicon-desa.png" />
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="../dashbor/index.php"><img src="../../images/logo-hitam.svg" class="mr-2" alt="logo"/></a>
        <a class="navbar-brand brand-logo-mini" href="../dashbor/index.php"><img src="../../images/logo-kecil.svg" alt="logo"/></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav mr-lg-2">
  <li class="nav-item nav-search d-block d-lg-block">
    <form action="" method="post">
      <div class="input-group">
        <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
          <span class="input-group-text" id="search">
            <i class="icon-search"></i>
          </span>
        </div>
        <input type="text" class="form-control" id="keyword" placeholder="Search now" aria-label="search" aria-describedby="search">
      </div>
    </form>
  </li>
</ul>

        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <i class="icon-ellipsis"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a href="../login/logout.php" class="dropdown-item">
                <i class="ti-power-off text-primary"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="icon-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="../dashbor/index.php">
              <i class="mdi mdi-view-dashboard menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="warga.php">
              <i class="mdi mdi-account menu-icon"></i>
              <span class="menu-title">Warga</span>
            </a>
          </li>          
          <li class="nav-item">
            <a class="nav-link" href="../kk/kk.php">
              <i class="mdi mdi-account-multiple menu-icon"></i>
              <span class="menu-title">Kartu Keluarga</span>
            </a>
          </li> 
          <hr>
          <li class="nav-item">
            <a class="nav-link" href="../user/user.php">
              <i class="mdi mdi-account-circle menu-icon"></i>
              <span class="menu-title">User</span>
            </a>
          </li>           
        </ul>
      </nav>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                        <h4 class="card-title">Data Warga</h4>
                        <div class="ml-auto mb-3">
                            <button type="button" class="btn btn-outline-primary btn-fw btn-sm" data-toggle="modal" data-target="#addWargaModal"><i class="mdi mdi-plus mr-2"></i>Tambah</button>
                        </div>
                    <div class="table-responsive" id="container">
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>
                              #
                            </th>
                            <th>
                              Nama Warga
                            </th>
                            <th>
                              NIK
                            </th>
                            <th>
                              L/P
                            </th>
                            <th>
                              Usia
                            </th>
                            <th>
                              Agama
                            </th>
                            <th>
                              Action
                            </th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php $nomor = 1; ?>
                        <?php foreach ($data_warga as $warga) : ?>
                          <tr>
                            <td class="py-1">
                            <?php echo $nomor++ ?>.
                            </td>
                            <td class="text-wrap">
                            <?php echo $warga['nama_warga'] ?>
                            </td>
                            <td>
                            <?php echo $warga['nik_warga'] ?>
                            </td>
                            <td>
                            <?php echo $warga['jenis_kelamin_warga'] ?>
                            </td>
                            <!-- <td>
                              <?php echo ($warga['tanggal_lahir_warga'] != '0000-00-00') ? date('d-m-Y', strtotime($warga['tanggal_lahir_warga'])) : ''?>
                            </td> -->
                            <td>
                            <?php echo $warga['usia_warga'] ?>
                            </td>
                            <td>
                            <?php echo $warga['agama_warga'] ?>
                            </td>
                            <td>
                                <div class="dropdown" style="cursor: pointer;">
                                    <button class="btn btn-danger btn-sm dropdown-toggle" type="button" id="dropdownMenuSizeButton3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton3">
                                      <a class="dropdown-item" href="show.php?id_warga=<?php echo $warga['id_warga'] ?>">Detail</a>
                                      <!-- <a class="dropdown-item" data-toggle="modal" data-target="#editWargaModal<?php echo $warga['id_warga']; ?>">Ubah</a> -->
                                      <a class="dropdown-item" href="delete.php?id_warga=<?php echo $warga['id_warga'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                    </div>
                                  </div>
                            </td>
                          </tr>
                          <?php endforeach ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <nav aria-label="Page navigation example">
                      <ul class="pagination justify-content-center">
                          <!-- Previous Button -->
                          <?php if ($pageOn > 1) : ?>
                              <li class="page-item"><a class="page-link" href="?page=<?= $pageOn - 1; ?>" tabindex="-1">&laquo;</a></li>
                          <?php else : ?>
                              <li class="page-item disabled"><a class="page-link" href="#" tabindex="-1">&laquo;</a></li>
                          <?php endif; ?>
                          
                          <!-- Display First Page -->
                          <?php if ($pageOn > 4) : ?>
                              <li class="page-item"><a class="page-link" href="?page=1">1</a></li>
                              <li class="page-item disabled"><span class="page-link">...</span></li>
                          <?php endif; ?>
                            
                          <!-- Display Pages Before and After Current Page -->
                          <?php
                          $startPage = max(2, $pageOn - 1); // Start page should be at least 2
                          $endPage = min($jmlPage - 1, $pageOn + 1); // End page should be at most $jmlPage - 1
                          
                          for ($i = $startPage; $i <= $endPage; $i++) : ?>
                              <li class="page-item <?= $pageOn == $i ? 'active' : ''; ?>">
                                  <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                              </li>
                          <?php endfor; ?>
                          
                          <!-- Ellipsis After Current Page -->
                          <?php if ($pageOn < $jmlPage - 2) : ?>
                              <li class="page-item disabled"><span class="page-link">...</span></li>
                              <li class="page-item"><a class="page-link" href="?page=<?= $jmlPage; ?>"><?= $jmlPage; ?></a></li>
                          <?php endif; ?>
                          
                          <!-- Next Button -->
                          <?php if ($pageOn < $jmlPage) : ?>
                              <li class="page-item"><a class="page-link" href="?page=<?= $pageOn + 1; ?>">&raquo;</a></li>
                          <?php else : ?>
                              <li class="page-item disabled"><a class="page-link" href="#" tabindex="-1">&raquo;</a></li>
                          <?php endif; ?>
                      </ul>
                  </nav>

                </div>
              </div>
            </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2021.  Premium <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap admin template</a> from BootstrapDash. All rights reserved.</span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="ti-heart text-danger ml-1"></i></span>
          </div>
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Distributed by <a href="https://www.themewagon.com/" target="_blank">Themewagon</a></span> 
          </div>
        </footer> 
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>   
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

<!-- Modal Add -->
<div class="modal fade" id="addWargaModal" tabindex="-1" role="dialog" aria-labelledby="addWargaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="margin: auto;" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="addWargaModalLabel">Tambah Warga</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
              <form id="" action="store.php" method="post">
                <div class="row">
                  <!-- Kolom Kiri -->
                  <div class="col-md-6">
                      <div class="form-group">
                          <label for="">Nama Warga</label>
                          <input type="text" class="form-control" name="nama_warga" placeholder="Masukkan Nama Warga" required>
                      </div>
                      <div class="form-group">
                          <label for="">NIK</label>
                          <input type="text" class="form-control" name="nik_warga" placeholder="Masukkan NIK" required>
                      </div>
                      <div class="form-group">
                          <label for="">Jenis Kelamin</label>
                          <select class="form-control" name="jenis_kelamin_warga" required>
                              <option value="" hidden>Pilih Jenis Kelamin</option>
                              <option value="L">Laki-laki</option>
                              <option value="P">Perempuan</option>
                          </select>
                      </div>
                      <div class="form-group">
                          <label for="">Tempat Lahir</label>
                          <input type="text" class="form-control" name="tempat_lahir_warga" placeholder="Masukkan Tempat Lahir" required>
                      </div>
                      <div class="form-group">
                          <label for="">Tanggal Lahir</label>
                          <input type="date" class="form-control datepicker" name="tanggal_lahir_warga" required>
                      </div>
                      <div class="form-group">
                          <label for="">Agama</label>
                          <select class="form-control selectlive" name="agama_warga" required>
                              <option value="" hidden>Pilih Agama</option>
                              <option value="Islam">Islam</option>
                              <option value="Kristen">Kristen</option>
                              <option value="Katholik">Katholik</option>
                              <option value="Hindu">Hindu</option>
                              <option value="Budha">Budha</option>
                              <option value="Konghucu">Konghucu</option>
                          </select>
                      </div>
                  </div>
              
                  <!-- Kolom Kanan -->
                  <div class="col-md-6">
                      <div class="form-group">
                          <label for="">Pendidikan Terakhir</label>
                          <select class="form-control selectlive" name="pendidikan_terakhir_warga" required>
                              <option value="" hidden>Pilih Pendidikan Terakhir</option>
                              <option value="Tidak Sekolah">Tidak Sekolah</option>
                              <option value="Tidak Lulus SD dan Sederajat">Tidak Lulus SD dan Sederajat</option>
                              <option value="SD dan Sederajat">SD dan Sederajat</option>
                              <option value="SMP dan Sederajat">SMP dan Sederajat</option>
                              <option value="SMA dan Sederajat">SMA dan Sederajat</option>
                              <option value="Diploma 1-3">Diploma 1-3</option>
                              <option value="S1 dan Sederajat">S1 dan Sederajat</option>
                              <option value="S2 dan Sederajat">S2 dan Sederajat</option>
                              <option value="S3 dan Sederajat">S3 dan Sederajat</option>
                              <option value="Pesantren Seminari, Wihara, dan sejenisnya">Pesantren Seminari, Wihara, dan sejenisnya</option>
                          </select>
                      </div>
                      <div class="form-group">
                          <label for="">Pekerjaan</label>
                          <input type="text" class="form-control" name="pekerjaan_warga" placeholder="Masukkan Pekerjaan" required>
                      </div>
                      <div class="form-group">
                          <label for="">Status Perkawinan</label>
                          <select class="form-control selectpicker" name="status_perkawinan_warga" required>
                              <option value="" hidden>Pilih Status Perkawinan</option>
                              <option value="Kawin">Kawin</option>
                              <option value="Kawin Tidak Tercatat">Kawin Tidak Tercatat</option>
                              <option value="Tidak Kawin">Tidak Kawin</option>
                              <option value="Cerai Hidup">Cerai Hidup</option>
                              <option value="Cerai Mati">Cerai Mati</option>
                          </select>
                      </div>
                      <div class="form-group">
                          <label for="">Warga Negara</label>
                          <select class="form-control selectpicker" name="warga_negara" required>
                              <option value="" hidden>Pilih Warga Negara</option>
                              <option value="WNI">WNI</option>
                              <option value="WNA">WNA</option>
                          </select>
                      </div>
                      <div class="form-group">
                          <label for="">Fasilitas Kesehatan</label>
                          <input type="text" class="form-control" name="faskes" placeholder="Masukkan Fasilitas Kesehatan" required>
                      </div>
                  </div>
              </div>              
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger btn-fw" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary btn-fw" id="">Simpan</button>
            </div>
          </form>
      </div>
  </div>
</div>

<script>
  var keyword = document.getElementById('keyword');
  var container =document.getElementById('container');

  keyword.addEventListener('keyup', function() {
    var xhr = new XMLHttpRequest();
    
    xhr.onreadystatechange = function() {
      if( xhr.readyState == 4 && xhr.status == 200 ) {
        container.innerHTML = xhr.responseText;
      }
    }

    xhr.open('GET', 'search.php?keyword=' + keyword.value, true);
    xhr.send();
  });
</script>

  <!-- plugins:js -->
  <script src="../../vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="../../vendors/chart.js/Chart.min.js"></script>
  <script src="../../vendors/datatables.net/jquery.dataTables.js"></script>
  <script src="../../vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
  <script src="../../js/dataTables.select.min.js"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="../../js/off-canvas.js"></script>
  <script src="../../js/hoverable-collapse.js"></script>
  <script src="../../js/template.js"></script>
  <script src="../../js/settings.js"></script>
  <script src="../../js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="../../js/warga.js"></script>
  <script src="../../js/Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page-->
</body>

</html>

