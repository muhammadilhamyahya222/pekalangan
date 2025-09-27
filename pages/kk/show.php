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
  <title>Detail KK - Admin</title>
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
            <a class="nav-link" href="../warga/warga.php">
              <i class="mdi mdi-account menu-icon"></i>
              <span class="menu-title">Warga</span>
            </a>
          </li>          
          <li class="nav-item">
            <a class="nav-link" href="kk.php">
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
                  <h4 class="card-title" style="text-align: center;">Data Kartu Keluarga</h4>
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <tbody>
                        <tr>
                          <th width="25%">Nomor Kartu Keluarga</th>
                          <td width="75%"><?php echo $data_keluarga[0]['nomor_keluarga'] ?></td>
                        </tr>
                        <tr>
                          <th>Kepala Keluarga</th>
                          <td><?php echo $data_keluarga[0]['nama_warga'] ?></td>
                        </tr>
                        <tr>
                          <th>NIK Kepala Keluarga</th>
                          <td><?php echo $data_keluarga[0]['nik_warga'] ?></td>
                        </tr>
                        <tr>
                          <th>Foto Kartu Keluarga</th>
                          <td><a href="<?php echo $data_keluarga[0]['foto_kartu_keluarga'] ?>" target="_blank"><?php echo $data_keluarga[0]['foto_kartu_keluarga'] ?></a></td>
                        </tr>
                        <tr>
                          <th>Foto Kartu Keluarga</th>
                          <td><a href="<?php echo $data_keluarga[0]['foto_rumah'] ?>" target="_blank"><?php echo $data_keluarga[0]['foto_rumah'] ?></a></td>
                        </tr>
                        <!-- <tr>
                          <th>Foto Kartu Keluarga</th>
                          <td>
                          <?php if(!empty($data_keluarga[0]['foto_kartu_keluarga'])): ?>
                            <button class="btn btn-info btn-sm" onclick="openModal('assets/fotokk/<?php echo $data_keluarga[0]['foto_kartu_keluarga'] ?>')">Show</button>
                          <?php else: ?>
                            Tidak ada foto kartu keluarga.
                          <?php endif; ?>
                          </td>
                        </tr>
                        <tr>
                          <th>Foto Rumah</th>
                          <td>
                          <?php if(!empty($data_keluarga[0]['foto_rumah'])): ?>
                            <button class="btn btn-info btn-sm" onclick="openModal('assets/fotorumah/<?php echo $data_keluarga[0]['foto_rumah'] ?>')">Show</button>
                          <?php else: ?>
                            Tidak ada foto rumah.
                          <?php endif; ?>
                          </td>
                        </tr> -->
                      </tbody>
                    </table>
                    <div class="text-right mt-4 mb-3">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editKKModal">
                  Edit Data KK
                </button>
              </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title text-center">Data Anggota Keluarga</h4>
                    <div class="table-responsive">
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>NIK</th>
                            <th>Nama Warga</th>
                            <th>Tempat Lahir</th>
                            <th>Lahir</th>
                            <th>Agama</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php $nomor = 1; ?>
                        <?php foreach ($data_anggota_keluarga as $anggota_keluarga) : ?>
                          <tr>
                            <td class="py-1"><?php echo $nomor++ ?>.</td>
                            <td><?php echo $anggota_keluarga['nik_warga'] ?></td>
                            <td class="text-wrap"><?php echo $anggota_keluarga['nama_warga'] ?></td>
                            <td><?php echo $anggota_keluarga['tempat_lahir_warga'] ?></td>
                            <td><?php echo ($anggota_keluarga['tanggal_lahir_warga'] != '0000-00-00') ? date('d-m-Y', strtotime($anggota_keluarga['tanggal_lahir_warga'])) : ''?></td>
                            <td><?php echo $anggota_keluarga['agama_warga'] ?></td>
                            <td>
                              <div class="dropdown" style="cursor: pointer;">
                                <button class="btn btn-danger btn-sm dropdown-toggle" type="button" id="dropdownMenuSizeButton3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton3">
                                  <a class="dropdown-item" href="../warga/show.php?id_warga=<?php echo $anggota_keluarga['id_warga'] ?>">Detail</a>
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
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title" style="text-align: center;">Data Alamat</h4>
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <tbody>
                        <tr>
                          <th width="25%">Dusun</th>
                          <td width="75%"><?php echo $data_keluarga[0]['dusun_keluarga'] ?></td>
                        </tr>
                        <tr>
                          <th>RT</th>
                          <td><?php echo $data_keluarga[0]['rt_keluarga'] ?></td>
                        </tr>
                        <tr>
                          <th>RW</th>
                          <td><?php echo $data_keluarga[0]['rw_keluarga'] ?></td>
                        </tr>
                        <tr>
                          <th>Desa/Kelurahan</th>
                          <td><?php echo $data_keluarga[0]['desa_kelurahan_keluarga'] ?></td>
                        </tr>
                        <tr>
                          <th>Kecamatan</th>
                          <td><?php echo $data_keluarga[0]['kecamatan_keluarga'] ?></td>
                        </tr>
                        <tr>
                          <th>Kabupaten/Kota</th>
                          <td><?php echo $data_keluarga[0]['kabupaten_kota_keluarga'] ?></td>
                        </tr>
                        <tr>
                          <th>Kode Pos</th>
                          <td><?php echo $data_keluarga[0]['kode_pos_keluarga'] ?></td>
                        </tr>
                      </tbody>
                    </table>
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
                          <td width="75%"><?php echo $data_keluarga[0]['nama_user'] ?></td>
                        </tr>
                        <tr>
                          <th>Diinput</th>
                          <td><?php echo $data_keluarga[0]['created_at'] ?></td>
                        </tr>
                        <tr>
                          <th>Diperbaharui</th>
                          <td><?php echo $data_keluarga[0]['updated_at'] ?></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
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

<!-- Modal Edit -->
<div class="modal fade" id="editKKModal" tabindex="-1" role="dialog" aria-labelledby="editKKModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="margin: auto;" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="editKKModalLabel">Edit Data Warga</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
              <form action="update.php" method="post" enctype="multipart/form-data">
                <div class="row">
                    <!-- Kolom Kiri -->
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="nomor_keluarga">Nomor Kartu Keluarga</label>
                        <input type="text" class="form-control" name="nomor_keluarga" value="<?php echo htmlspecialchars($data_keluarga[0]['nomor_keluarga']) ?>" required>
                      </div>
                      <div class="form-group">
                        <label for="">Kepala Keluarga</label>
                        <select class="form-control selectpicker" data-live-search="true" name="id_kepala_keluarga" required>
                          <option value="<?php echo htmlspecialchars($data_keluarga[0]['id_warga']) ?>" selected><?php echo htmlspecialchars($data_keluarga[0]['nama_warga']) ?></option>
                          <?php foreach ($data_warga as $warga) : ?>
                          <option value="<?php echo $warga['id_warga'] ?>">
                            <?php echo $warga['nama_warga'] ?> (NIK: <?php echo $warga['nik_warga'] ?>)
                          </option>
                          <?php endforeach ?>
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="">No HP</label>
                        <input type="text" class="form-control" name="nohp" value="<?php echo htmlspecialchars($data_keluarga[0]['nohp']) ?>" required>
                      </div>
                      <div class="form-group">
                        <label for="">Aset</label>
                        <input type="text" class="form-control" name="aset" value="<?php echo htmlspecialchars($data_keluarga[0]['aset']) ?>" required>
                      </div>
                      <div class="form-group">
                        <label for="">Bantuan</label>
                        <input type="text" class="form-control" name="bantuan" value="<?php echo htmlspecialchars($data_keluarga[0]['bantuan']) ?>" required>
                      </div>
                      <div class="form-group">
                        <label for="jamban">Jamban</label>
                        <div style="margin-top: 16px;">
                          <label style="margin-right: 20px;">
                            <input type="radio" name="jamban" value="Ya" <?php echo (htmlspecialchars($data_keluarga[0]['jamban'] == 'Ya') ? 'checked' : ''); ?> required>
                            Ya
                          </label>
                          <label>
                            <input type="radio" name="jamban" value="Tidak" <?php echo (htmlspecialchars($data_keluarga[0]['jamban'] == 'Tidak') ? 'checked' : ''); ?> required>
                            Tidak
                          </label>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="">Foto Kartu Keluarga</label>
                        <input type="text" class="form-control" name="foto_kartu_keluarga" value="<?php echo htmlspecialchars($data_keluarga[0]['foto_kartu_keluarga']) ?>">
                        <!-- <img src="assets/fotokk/<?php echo htmlspecialchars($data_keluarga[0]['foto_kartu_keluarga']); ?>" width="100"> -->
                      </div>
                      <div class="form-group">
                        <label for="">Foto Rumah</label>
                        <input type="text" class="form-control" name="foto_rumah" value="<?php echo htmlspecialchars($data_keluarga[0]['foto_rumah']) ?>">
                        <!-- <img src="assets/fotorumah/<?php echo htmlspecialchars($data_keluarga[0]['foto_rumah']); ?>" width="100"> -->
                      </div>
                    </div>                  
                    <!-- Kolom Kanan -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Dusun</label>
                            <select class="form-control" name="dusun_keluarga" required>
                            <option value="<?php echo htmlspecialchars($data_keluarga[0]['dusun_keluarga']) ?>" selected disabled hidden><?php echo htmlspecialchars($data_keluarga[0]['dusun_keluarga']) ?></option>
                            <option value="Krajan" <?php echo (htmlspecialchars($data_keluarga[0]['dusun_keluarga'] == 'Krajan') ? 'selected' : ''); ?>>Krajan</option>
                            <option value="Cermee" <?php echo (htmlspecialchars($data_keluarga[0]['dusun_keluarga'] == 'Cermee') ? 'selected' : ''); ?>>Cermee</option>
                            <option value="Berabi" <?php echo (htmlspecialchars($data_keluarga[0]['dusun_keluarga'] == 'Berabi') ? 'selected' : ''); ?>>Berabi</option>
                            <option value="Pancoran" <?php echo (htmlspecialchars($data_keluarga[0]['dusun_keluarga'] == 'Pancoran') ? 'selected' : ''); ?>>Pancoran</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">Desa/Kelurahan</label>
                            <input type="text" class="form-control" name="desa_kelurahan_keluarga" value="<?php echo htmlspecialchars($data_keluarga[0]['desa_kelurahan_keluarga']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">Kecamatan</label>
                            <input type="text" class="form-control" name="kecamatan_keluarga" value="<?php echo htmlspecialchars($data_keluarga[0]['kecamatan_keluarga']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">Kabupaten/Kota</label>
                            <input type="text" class="form-control" name="kabupaten_kota_keluarga" value="<?php echo htmlspecialchars($data_keluarga[0]['kabupaten_kota_keluarga']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">RT</label>
                            <input type="text" class="form-control" name="rt_keluarga" value="<?php echo htmlspecialchars($data_keluarga[0]['rt_keluarga']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">RW</label>
                            <input type="text" class="form-control" name="rw_keluarga" value="<?php echo htmlspecialchars($data_keluarga[0]['rw_keluarga']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">Kode Pos</label>
                            <input type="text" class="form-control" name="kode_pos_keluarga" value="<?php echo htmlspecialchars($data_keluarga[0]['kode_pos_keluarga']) ?>" required>
                        </div>
                        
                    </div>
                  </div> 
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-danger btn-fw" data-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-primary btn-fw">Simpan</button>
                  <input type="hidden" name="id_keluarga" value="<?php echo htmlspecialchars($data_keluarga[0]['id_keluarga']) ?>">
                </div>
              </form>
      </div>
  </div>
</div>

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

