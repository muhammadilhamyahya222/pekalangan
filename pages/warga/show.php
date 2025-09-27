<?php
session_start();
if (!isset($_SESSION['user'])) {
  // jika user belum login
  header('Location: ../login');
  exit();
}
?>

<?php include_once('data-show.php');?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Detail Warga - Admin</title>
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
          <li class="nav-item nav-search d-none d-lg-block">
            <div class="input-group">
              <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
                <span class="input-group-text" id="search">
                  <i class="icon-search"></i>
                </span>
              </div>
              <input type="text" class="form-control" id="navbar-search-input" placeholder="Search now" aria-label="search" aria-describedby="search">
            </div>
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
      </nav>
      <!-- partial -->
      <div class="main-panel">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title" style="text-align: center;">Data Warga</h4>
            <div class="table-responsive">
              <table class="table table-hover">
                <tbody>
                  <tr>
                    <th width="25%">Nama Warga</th>
                    <td width="75%"><?php echo htmlspecialchars($data_warga[0]['nama_warga']); ?></td>
                  </tr>
                  <tr>
                    <th>NIK</th>
                    <td><?php echo htmlspecialchars($data_warga[0]['nik_warga']); ?></td>
                  </tr>
                  <tr>
                    <th>Jenis Kelamin</th>
                    <td><?php echo htmlspecialchars($data_warga[0]['jenis_kelamin_warga']); ?></td>
                  </tr>
                  <tr>
                    <th>Tempat Lahir</th>
                    <td><?php echo htmlspecialchars($data_warga[0]['tempat_lahir_warga']); ?></td>
                  </tr>
                  <tr>
                    <th>Tanggal Lahir</th>
                    <td><?php echo ($data_warga[0]['tanggal_lahir_warga'] != '0000-00-00') ? date('d-m-Y', strtotime($data_warga[0]['tanggal_lahir_warga'])) : ''; ?></td>
                  </tr>
                  <tr>
                    <th>Usia</th>
                    <td>
                    <?php 
                      if ($data_warga[0]['tanggal_lahir_warga'] != '0000-00-00') {
                          $tanggal_lahir = new DateTime($data_warga[0]['tanggal_lahir_warga']);
                          $tanggal_sekarang = new DateTime();
                          $usia = $tanggal_sekarang->diff($tanggal_lahir)->y;
                          echo $usia . ' Tahun';
                      } else {
                          echo '-';
                      }
                    ?>
                    </td>
                  </tr>
                  <tr>
                    <th>Agama</th>
                    <td><?php echo htmlspecialchars($data_warga[0]['agama_warga']); ?></td>
                  </tr>
                  <tr>
                    <th>Pendidikan Terakhir</th>
                    <td><?php echo htmlspecialchars($data_warga[0]['pendidikan_terakhir_warga']); ?></td>
                  </tr>
                  <tr>
                    <th>Pekerjaan</th>
                    <td><?php echo htmlspecialchars($data_warga[0]['pekerjaan_warga']); ?></td>
                  </tr>
                  <tr>
                    <th>Status Perkawinan</th>
                    <td><?php echo htmlspecialchars($data_warga[0]['status_perkawinan_warga']); ?></td>
                  </tr>
                  <tr>
                    <th>Warga Negara</th>
                    <td><?php echo htmlspecialchars($data_warga[0]['warga_negara']); ?></td>
                  </tr>
                  <tr>
                    <th>Fasilitas Kesehatan</th>
                    <td><?php echo htmlspecialchars($data_warga[0]['faskes']); ?></td>
                  </tr>
                </tbody>
              </table>
              <!-- Tombol Edit dengan jarak di atas -->
              <div class="text-right mt-4 mb-3">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editWargaModal">
                  Edit Data Warga
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title" style="text-align: center;">Data Aplikasi</h4>
            <div class="table-responsive">
              <table class="table table-hover">
                <tbody>
                  <tr>
                    <th width="25%">Diinput Oleh</th>
                    <td width="75%"><?php echo htmlspecialchars($data_warga[0]['nama_user']); ?></td>
                  </tr>
                  <tr>
                    <th>Diinput</th>
                    <td><?php echo htmlspecialchars($data_warga[0]['created_at']); ?></td>
                  </tr>
                  <tr>
                    <th>Diperbaharui</th>
                    <td><?php echo htmlspecialchars($data_warga[0]['updated_at']); ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Edit -->
  <div class="modal fade" id="editWargaModal" tabindex="-1" role="dialog" aria-labelledby="editWargaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="margin:auto;">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editWargaModalLabel">Edit Data Warga</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body ">
          <form action="update.php" method="post">
            <div class="row">
              <!-- Kolom Kiri -->
              <div class="col-md-6">
                <div class="form-group">
                  <label for="nama_warga">Nama Warga</label>
                  <input type="text" class="form-control" id="nama_warga" name="nama_warga" value="<?php echo htmlspecialchars($data_warga[0]['nama_warga']); ?>">
                </div>
                <div class="form-group">
                  <label for="nik_warga">NIK</label>
                  <input type="text" class="form-control" id="nik_warga" name="nik_warga" value="<?php echo htmlspecialchars($data_warga[0]['nik_warga']); ?>">
                </div>
                <div class="form-group">
                  <label for="jenis_kelamin_warga">Jenis Kelamin</label>
                  <select class="form-control" id="jenis_kelamin_warga" name="jenis_kelamin_warga" required>
                    <option value="L" <?php echo $data_warga[0]['jenis_kelamin_warga'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                    <option value="P" <?php echo $data_warga[0]['jenis_kelamin_warga'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="tempat_lahir_warga">Tempat Lahir</label>
                  <input type="text" class="form-control" id="tempat_lahir_warga" name="tempat_lahir_warga" value="<?php echo htmlspecialchars($data_warga[0]['tempat_lahir_warga']); ?>">
                </div>
                <div class="form-group">
                  <label for="tanggal_lahir_warga">Tanggal Lahir</label>
                  <input type="date" class="form-control datepicker" id="tanggal_lahir_warga" name="tanggal_lahir_warga" value="<?php echo htmlspecialchars($data_warga[0]['tanggal_lahir_warga']); ?>">
                </div>
                <div class="form-group">
                  <label for="agama_warga">Agama</label>
                  <select class="form-control" id="agama_warga" name="agama_warga" required>
                    <option value="Islam" <?php echo $data_warga[0]['agama_warga'] == 'Islam' ? 'selected' : ''; ?>>Islam</option>
                    <option value="Kristen" <?php echo $data_warga[0]['agama_warga'] == 'Kristen' ? 'selected' : ''; ?>>Kristen</option>
                    <option value="Katholik" <?php echo $data_warga[0]['agama_warga'] == 'Katholik' ? 'selected' : ''; ?>>Katholik</option>
                    <option value="Hindu" <?php echo $data_warga[0]['agama_warga'] == 'Hindu' ? 'selected' : ''; ?>>Hindu</option>
                    <option value="Budha" <?php echo $data_warga[0]['agama_warga'] == 'Budha' ? 'selected' : ''; ?>>Budha</option>
                  </select>
                </div>
              </div>
              <!-- Kolom Kanan -->
              <div class="col-md-6">
                <div class="form-group">
                  <label for="pendidikan_terakhir_warga">Pendidikan Terakhir</label>
                  <select class="form-control" id="pendidikan_terakhir_warga" name="pendidikan_terakhir_warga" required>
                    <option value="<?php echo htmlspecialchars($data_warga[0]['pendidikan_terakhir_warga']); ?>" selected hidden><?php echo htmlspecialchars($data_warga[0]['pendidikan_terakhir_warga']); ?></option>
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
                  <label for="pekerjaan_warga">Pekerjaan</label>
                  <input type="text" class="form-control" id="pekerjaan_warga" name="pekerjaan_warga" value="<?php echo htmlspecialchars($data_warga[0]['pekerjaan_warga']); ?>">
                </div>
                <div class="form-group">
                  <label for="status_perkawinan_warga">Status Perkawinan</label>
                  <select class="form-control" id="status_perkawinan_warga" name="status_perkawinan_warga" required>
                    <option value="Kawin" <?php echo $data_warga[0]['status_perkawinan_warga'] == 'Kawin' ? 'selected' : ''; ?>>Kawin</option>
                    <option value="Kawin Tidak Tercatat" <?php echo $data_warga[0]['status_perkawinan_warga'] == 'Kawin Tidak Tercatat' ? 'selected' : ''; ?>>Kawin Tidak Tercatat</option>
                    <option value="Tidak Kawin" <?php echo $data_warga[0]['status_perkawinan_warga'] == 'Tidak Kawin' ? 'selected' : ''; ?>>Tidak Kawin</option>
                    <option value="Cerai Hidup" <?php echo $data_warga[0]['status_perkawinan_warga'] == 'Cerai Hidup' ? 'selected' : ''; ?>>Cerai Hidup</option>
                    <option value="Cerai Mati" <?php echo $data_warga[0]['status_perkawinan_warga'] == 'Cerai Mati' ? 'selected' : ''; ?>>Cerai Mati</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="warga_negara">Warga Negara</label>
                  <select class="form-control" id="warga_negara" name="warga_negara" required>
                    <option value="WNI" <?php echo $data_warga[0]['warga_negara'] == 'WNI' ? 'selected' : ''; ?>>WNI</option>
                    <option value="WNA" <?php echo $data_warga[0]['warga_negara'] == 'WNA' ? 'selected' : ''; ?>>WNA</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="faskes">Fasilitas Kesehatan</label>
                  <input type="text" class="form-control" id="faskes" name="faskes" value="<?php echo htmlspecialchars($data_warga[0]['faskes']); ?>">
                </div>
              </div>
            </div>
            <input type="hidden" name="id_warga" value="<?php echo htmlspecialchars($data_warga[0]['id_warga']); ?>">
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- content-wrapper ends -->
  <!-- partial:partials/_footer.html -->
  <footer class="footer">
    <div class="d-sm-flex justify-content-center justify-content-sm-between">
      <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2021. Premium <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap admin template</a> from BootstrapDash. All rights reserved.</span>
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