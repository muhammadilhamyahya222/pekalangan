<?php
session_start();
if (!isset($_SESSION['user'])) {
  // jika user belum login
  header('Location: ../login');
  exit();
}
?>

<?php include('data-index.php') ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Data User - Admin</title>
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
    <!-- partial:../../partials/_navbar.html -->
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
      <!-- partial:../../partials/_settings-panel.html -->
      <!-- partial -->
      <!-- partial:../../partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="../dashbor/index.php">
              <i class="mdi mdi-view-dashboard menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../warga/warga.php">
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
            <a class="nav-link" href="user.php">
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
            <!-- Kolom Utama -->
            <div class="col-md-5 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Formulir User</h4>
                  <form action="store.php" method="post" class="forms-sample">
                    <div class="row">
                      <!-- Kolom Kiri -->
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="">Nama User</label>
                          <input type="text" class="form-control" name="nama_user" placeholder="Username" required>
                        </div>
                        <div class="form-group">
                          <label for="">Username</label>
                          <input type="text" class="form-control" name="username_user" placeholder="Username" required>
                        </div>
                        <div class="form-group">
                          <label for="">Password</label>
                          <input type="password" class="form-control" name="password_user" placeholder="Password" required>
                        </div>
                        <div class="form-group">
                          <label for="">Keterangan</label>
                          <input type="text" class="form-control" name="keterangan_user" placeholder="Keterangan">
                        </div>
                        <div class="form-group">
                          <label for="">Status</label>
                          <select class="form-control" name="status_user" required>
                            <option value="" hidden>Pilih Status</option>
                            <option value="Admin">Admin</option>
                            <option value="RT">Kepala RT</option>
                            <option value="RW">Kepala RW</option>
                          </select>
                        </div>
                      </div>
                      
                      <!-- Kolom Kanan -->
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="">Dusun</label>
                          <select class="form-control" name="dusun_user" required>
                              <option value="" hidden>Pilih Dusun</option>
                              <option value="Krajan">Krajan</option>
                              <option value="Cermee">Cermee</option>
                              <option value="Berabi">Berabi</option>
                              <option value="Pancoran">Pancoran</option>
                          </select>
                        </div>
                        <div class="form-group">
                          <label for="">Desa/Kelurahan</label>
                          <input type="text" class="form-control" name="desa_kelurahan_user" placeholder="Desa/Kelurahan User" required>
                        </div>
                        <div class="form-group">
                          <label for="">Kecamatan</label>
                          <input type="text" class="form-control" name="kecamatan_user" placeholder="Kecamatan User" required>
                        </div>
                        <div class="form-group">
                          <label for="">Kabupaten/Kota</label>
                          <input type="text" class="form-control" name="kabupaten_kota_user" placeholder="Kabupaten/Kota User" required>
                        </div>
                        <div class="form-group">
                          <label for="">RT</label>
                          <input type="text" class="form-control" name="rt_user" placeholder="RT User" required>
                        </div>
                        <div class="form-group">
                          <label for="">RW</label>
                          <input type="text" class="form-control" name="rw_user" placeholder="RW User" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-fw">Submit</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <div class="col-lg-7 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Data User</h4>
                    <div class="table-responsive" id="container">
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Nama User</th>
                            <th>Username</th>
                            <th>Status</th>
                            <th>Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php $nomor = 1; ?>
                        <?php foreach ($data_user as $user) : ?>
                          <tr>
                            <td><?php echo $nomor++ ?>.</td>
                            <td><?php echo $user['nama_user'] ?></td>
                            <td><?php echo $user['username_user'] ?></td>
                            <td><?php echo $user['status_user'] ?></td>
                            <td>
                                <div class="dropdown" style="cursor: pointer;">
                                  <button class="btn btn-danger btn-sm dropdown-toggle" type="button" id="dropdownMenuSizeButton3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton3">
                                    <a class="dropdown-item" href="show.php?id_user=<?php echo $user['id_user'] ?>">Detail</a>
                                    <a class="dropdown-item" data-toggle="modal" data-target="#editUserModal<?php echo $user['id_user']; ?>">Ubah</a>
                                    <a class="dropdown-item" href="delete.php?id_user=<?php echo $user['id_user'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                  </div>
                                </div>
                            </td>
                          </tr>
                        <?php endforeach ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2021.  Premium <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap admin template</a> from BootstrapDash. All rights reserved.</span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="ti-heart text-danger ml-1"></i></span>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>

  
<?php foreach ($data_user as $user): ?>
<!-- Modal Edit -->
<div class="modal fade" id="editUserModal<?php echo $user['id_user']; ?>" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel<?php echo $user['id_user']; ?>" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="margin: auto;" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="editUserModalLabel<?php echo $user['id_user']; ?>">Edit Data User</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
              <form action="update.php" method="post">
                <div class="row">
                  <!-- Kolom Kiri -->
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="">Nama User</label>
                      <input type="text" class="form-control" name="nama_user" value="<?php echo htmlspecialchars($user['nama_user']); ?>" required>
                    </div>
                    <div class="form-group">
                      <label for="">Username</label>
                      <input type="text" class="form-control" name="username_user" value="<?php echo htmlspecialchars($user['username_user']); ?>" required>
                    </div>
                    <div class="form-group">
                      <label for="">Password</label>
                      <input type="password" class="form-control" name="password_user" value="<?php echo htmlspecialchars($user['password_user']); ?>" required>
                    </div>
                    <div class="form-group">
                      <label for="">Keterangan</label>
                      <input type="text" class="form-control" name="keterangan_user" value="<?php echo htmlspecialchars($user['keterangan_user']); ?>">
                    </div>
                    <div class="form-group">
                      <label for="">Status</label>
                      <select class="form-control" name="status_user" required>
                        <option value="<?php echo htmlspecialchars($user['status_user']); ?>" selected><?php echo htmlspecialchars($user['status_user']); ?></option>
                        <option value="Admin">Admin</option>
                        <option value="RT">Kepala RT</option>
                        <option value="RW">Kepala RW</option>
                      </select>
                    </div>
                  </div>
              
                  <!-- Kolom Kanan -->
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="">Dusun</label>
                      <select class="form-control" name="dusun_user" required>
                          <option value="<?php echo htmlspecialchars($user['dusun_user']); ?>" selected><?php echo htmlspecialchars($user['dusun_user']); ?></option>
                          <option value="Krajan">Krajan</option>
                          <option value="Cermee">Cermee</option>
                          <option value="Berabi">Berabi</option>
                          <option value="Pancoran">Pancoran</option>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="">Desa/Kelurahan</label>
                      <input type="text" class="form-control" name="desa_kelurahan_user" value="<?php echo htmlspecialchars($user['desa_kelurahan_user']); ?>" required>
                    </div>
                    <div class="form-group">
                      <label for="">Kecamatan</label>
                      <input type="text" class="form-control" name="kecamatan_user" value="<?php echo htmlspecialchars($user['kecamatan_user']); ?>" required>
                    </div>
                    <div class="form-group">
                      <label for="">Kabupaten/Kota</label>
                      <input type="text" class="form-control" name="kabupaten_kota_user" value="<?php echo htmlspecialchars($user['kabupaten_kota_user']); ?>" required>
                    </div>
                    <div class="form-group">
                      <label for="">RT</label>
                      <input type="text" class="form-control" name="rt_user" value="<?php echo htmlspecialchars($user['rt_user']); ?>" required>
                    </div>
                    <div class="form-group">
                      <label for="">RW</label>
                      <input type="text" class="form-control" name="rw_user" value="<?php echo htmlspecialchars($user['rw_user']); ?>" required>
                    </div>
                  </div>
              </div>
              
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger btn-fw" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary btn-fw">Simpan</button>
              <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($user['id_user']); ?>">
            </div>
          </form>
      </div>
  </div>
</div>
<?php endforeach; ?>

<script>
  var keyword = document.getElementById('keyword');
  var container = document.getElementById('container');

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
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="../../vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="../../vendors/typeahead.js/typeahead.bundle.min.js"></script>
  <script src="../../vendors/select2/select2.min.js"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="../../js/off-canvas.js"></script>
  <script src="../../js/hoverable-collapse.js"></script>
  <script src="../../js/template.js"></script>
  <script src="../../js/settings.js"></script>
  <script src="../../js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="../../js/file-upload.js"></script>
  <script src="../../js/typeahead.js"></script>
  <script src="../../js/select2.js"></script>
  <!-- End custom js for this page-->
</body>

</html>
