<?php
session_start();
if (!isset($_SESSION['user'])) {
  // jika user belum login
  header('Location: ../login');
  exit();
}
?>

<?php include_once('data-index.php');?>
<?php include_once('data-create.php');?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Data KK - Admin</title>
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

  <!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">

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
                        <h4 class="card-title">Data Kartu Keluarga</h4>
                        <div class="ml-auto mb-3">
                            <button type="button" class="btn btn-outline-primary btn-fw btn-sm" data-toggle="modal" data-target="#addKKModal"><i class="mdi mdi-plus mr-2"></i>Tambah</button>
                        </div>
                    <div class="table-responsive" id="container">
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>
                              #
                            </th>
                            <th>
                              No KK
                            </th>
                            <th>
                              Kepala Keluarga
                            </th>
                            <th>
                              Jumlah Anggota
                            </th>
                            <th>
                              Dusun
                            </th>
                            <th>
                              No HP
                            </th>
                            <th>
                              Action
                            </th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php $nomor = 1; ?>
                        <?php foreach ($data_kartu_keluarga as $kartu_keluarga) : ?>
                        
                        <?php
                        // hitung anggota
                        $query_jumlah_anggota = "SELECT COUNT(*) AS total FROM warga_has_kartu_keluarga WHERE id_keluarga = ".$kartu_keluarga['id_keluarga'];
                        $hasil_jumlah_anggota = mysqli_query($db, $query_jumlah_anggota);
                        $jumlah_jumlah_anggota = mysqli_fetch_assoc($hasil_jumlah_anggota);
                        ?>
                          <tr>
                            <td class="py-1">
                              <?php echo $nomor++ ?>.
                            </td>
                            <td>
                              <?php echo $kartu_keluarga['nomor_keluarga'] ?>
                            </td>
                            <td class="text-wrap">
                              <?php echo $kartu_keluarga['nama_warga'] ?>
                            </td>
                            <td>
                              <?php echo $jumlah_jumlah_anggota['total'] ?>
                            </td>
                            <td>
                              <?php echo $kartu_keluarga['dusun_keluarga'] ?>
                            </td>
                            <td>
                              <?php echo $kartu_keluarga['nohp'] ?>
                            </td>
                            <td>
                                <div class="dropdown" style="cursor: pointer;">
                                    <button class="btn btn-danger btn-sm dropdown-toggle" type="button" id="dropdownMenuSizeButton3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton3">
                                      <a class="dropdown-item" href="show.php?id_keluarga=<?php echo $kartu_keluarga['id_keluarga'] ?>">Detail</a>
                                      <a class="dropdown-item" href="edit-anggota.php?id_keluarga=<?php echo $kartu_keluarga['id_keluarga'] ?>">Ubah Anggota</a>
                                      <!-- <a class="dropdown-item" data-toggle="modal" data-target="#editKKModal<?php echo $kartu_keluarga['id_keluarga'] ?>">Ubah</a> -->
                                      <a class="dropdown-item" href="#" onclick="confirmDelete(<?php echo $kartu_keluarga['id_keluarga']; ?>)">Hapus</a>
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
<div class="modal fade" id="addKKModal" tabindex="-1" role="dialog" aria-labelledby="addKKModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="margin: auto;" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="addKKModalLabel">Tambah Warga</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
              <form id="" action="store.php" method="post" enctype="multipart/form-data">
                <div class="row">
                  <!-- Kolom Kiri -->
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="">Nomor Kartu Keluarga</label>
                      <input type="text" class="form-control" name="nomor_keluarga" placeholder="Masukkan Nomor Kartu Keluarga" required>
                    </div>
                    <div class="form-group">
                      <label for="">Kepala Keluarga</label>
                      <select class="form-control selectpicker" data-live-search="true" name="id_kepala_keluarga" data-container="body" required>
                        <option value="" hidden>Pilih Kepala Keluarga</option>
                        <?php foreach ($data_warga as $warga) : ?>
                          <option value="<?php echo $warga['id_warga'] ?>">
                            <?php echo $warga['nama_warga'] ?> (NIK: <?php echo $warga['nik_warga'] ?>)
                          </option>
                        <?php endforeach ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="">No HP</label>
                      <input type="text" class="form-control" name="nohp" placeholder="Masukkan No HP" required>
                    </div>
                    <div class="form-group">
                      <label for="">Aset</label>
                      <input type="text" class="form-control" name="aset" placeholder="Masukkan Aset" required>
                    </div>
                    <div class="form-group">
                      <label for="">Bantuan</label>
                      <input type="" class="form-control" name="bantuan" placeholder="Masukkan Bantuan" required>
                    </div>
                    <div class="form-group">
                      <label for="">Jamban</label>
                      <div style="margin-top: 16px;">
                        <label style="margin-right: 20px;">
                          <input type="radio" name="jamban" value="Ya" required>
                          Ya
                        </label>
                        <label>
                          <input type="radio" name="jamban" value="Tidak" required>
                          Tidak
                        </label>
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="">Foto Kartu Keluarga</label>
                      <input type="text" class="form-control" name="foto_kartu_keluarga" placeholder="Masukkan Link Foto Keluarga">
                    </div>
                    <div class="form-group">
                      <label for="">Foto Rumah</label>
                      <input type="text" class="form-control" name="foto_rumah" placeholder="Masukkan Link Foto Rumah">
                    </div>
                  </div>                  
                  <!-- Kolom Kanan -->
                  <div class="col-md-6">
                      <div class="form-group">
                          <label for="">Dusun</label>
                          <select class="form-control" name="dusun_keluarga" required>
                              <option value="<?php echo $_SESSION['user']['dusun_user'] ?>" selected hidden><?php echo $_SESSION['user']['dusun_user'] ?></option>
                              <option value="Krajan">Krajan</option>
                              <option value="Cermee">Cermee</option>
                              <option value="Berabi">Berabi</option>
                              <option value="Pancoran">Pancoran</option>
                          </select>
                      </div>
                      <div class="form-group">
                          <label for="">Desa/Kelurahan</label>
                          <input type="text" class="form-control" name="desa_kelurahan_keluarga" value="<?php echo $_SESSION['user']['desa_kelurahan_user'] ?>" placeholder="Masukkan Desa/Kelurahan" required>
                      </div>
                      <div class="form-group">
                          <label for="">Kecamatan</label>
                          <input type="text" class="form-control" name="kecamatan_keluarga" value="<?php echo $_SESSION['user']['kecamatan_user'] ?>" placeholder="Masukkan Kecamatan" required>
                      </div>
                      <div class="form-group">
                          <label for="">Kabupaten/Kota</label>
                          <input type="text" class="form-control" name="kabupaten_kota_keluarga"value="<?php echo $_SESSION['user']['kabupaten_kota_user'] ?>" placeholder="Masukkan Kabupaten/Kota" required>
                      </div>
                      <div class="form-group">
                          <label for="">RT</label>
                          <input type="text" class="form-control" name="rt_keluarga" value="<?php echo $_SESSION['user']['rt_user'] ?>" placeholder="Masukkan RT" required>
                      </div>
                      <div class="form-group">
                          <label for="">RW</label>
                          <input type="text" class="form-control" name="rw_keluarga" value="<?php echo $_SESSION['user']['rw_user'] ?>" placeholder="Masukkan RW" required>
                      </div>
                      <div class="form-group">
                          <label for="">Kode Pos</label>
                          <input type="text" class="form-control" name="kode_pos_keluarga" value="68281" placeholder="Masukkan Kode Pos" required>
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

<?php foreach ($data_kartu_keluarga as $kartu_keluarga) : ?>
<!-- Modal Edit -->
<div class="modal fade" id="editKKModal<?php echo $kartu_keluarga['id_keluarga'] ?>" tabindex="-1" role="dialog" aria-labelledby="editKKModalLabel<?php echo $kartu_keluarga['id_keluarga'] ?>" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="margin: auto;" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="editKKModalLabel<?php echo $kartu_keluarga['id_keluarga'] ?>">Edit Data Warga</h5>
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
                        <label for="">Nomor Kartu Keluarga</label>
                        <input type="text" class="form-control" name="nomor_keluarga" value="<?php echo htmlspecialchars($kartu_keluarga['nomor_keluarga']) ?>" required>
                      </div>
                      <div class="form-group">
                        <label for="">Kepala Keluarga</label>
                        <select class="form-control selectpicker" data-live-search="true" name="id_kepala_keluarga" required>
                          <option value="<?php echo htmlspecialchars($kartu_keluarga['id_warga']) ?>" selected><?php echo htmlspecialchars($kartu_keluarga['nama_warga']) ?></option>
                          <?php foreach ($data_warga as $warga) : ?>
                          <option value="<?php echo $warga['id_warga'] ?>">
                            <?php echo $warga['nama_warga'] ?> (NIK: <?php echo $warga['nik_warga'] ?>)
                          </option>
                          <?php endforeach ?>
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="">No HP</label>
                        <input type="text" class="form-control" name="nohp" value="<?php echo htmlspecialchars($kartu_keluarga['nohp']) ?>" required>
                      </div>
                      <div class="form-group">
                        <label for="">Aset</label>
                        <input type="text" class="form-control" name="aset" value="<?php echo htmlspecialchars($kartu_keluarga['aset']) ?>" required>
                      </div>
                      <div class="form-group">
                        <label for="">Bantuan</label>
                        <input type="text" class="form-control" name="bantuan" value="<?php echo htmlspecialchars($kartu_keluarga['bantuan']) ?>" required>
                      </div>
                      <div class="form-group">
                        <label for="jamban">Jamban</label>
                        <div style="margin-top: 16px;">
                          <label style="margin-right: 20px;">
                            <input type="radio" name="jamban" value="Ya" <?php echo (htmlspecialchars($kartu_keluarga['jamban'] == 'Ya') ? 'checked' : ''); ?> required>
                            Ya
                          </label>
                          <label>
                            <input type="radio" name="jamban" value="Tidak" <?php echo (htmlspecialchars($kartu_keluarga['jamban'] == 'Tidak') ? 'checked' : ''); ?> required>
                            Tidak
                          </label>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="">Foto Kartu Keluarga</label>
                        <input type="text" class="form-control" name="foto_kartu_keluarga" value="<?php echo htmlspecialchars($kartu_keluarga['foto_kartu_keluarga']) ?>">
                        <!-- <img src="assets/fotokk/<?php echo htmlspecialchars($kartu_keluarga['foto_kartu_keluarga']); ?>" width="100"> -->
                      </div>
                      <div class="form-group">
                        <label for="">Foto Rumah</label>
                        <input type="text" class="form-control" name="foto_rumah" value="<?php echo htmlspecialchars($kartu_keluarga['foto_rumah']) ?>">
                        <!-- <img src="assets/fotorumah/<?php echo htmlspecialchars($kartu_keluarga['foto_rumah']); ?>" width="100"> -->
                      </div>
                    </div>                  
                    <!-- Kolom Kanan -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Dusun</label>
                            <select class="form-control" name="dusun_keluarga" required>
                            <option value="<?php echo htmlspecialchars($kartu_keluarga['dusun_keluarga']) ?>" selected disabled hidden><?php echo htmlspecialchars($kartu_keluarga['dusun_keluarga']) ?></option>
                            <option value="Krajan" <?php echo (htmlspecialchars($kartu_keluarga['dusun_keluarga'] == 'Krajan') ? 'selected' : ''); ?>>Krajan</option>
                            <option value="Cermee" <?php echo (htmlspecialchars($kartu_keluarga['dusun_keluarga'] == 'Cermee') ? 'selected' : ''); ?>>Cermee</option>
                            <option value="Berabi" <?php echo (htmlspecialchars($kartu_keluarga['dusun_keluarga'] == 'Berabi') ? 'selected' : ''); ?>>Berabi</option>
                            <option value="Pancoran" <?php echo (htmlspecialchars($kartu_keluarga['dusun_keluarga'] == 'Pancoran') ? 'selected' : ''); ?>>Pancoran</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">Desa/Kelurahan</label>
                            <input type="text" class="form-control" name="desa_kelurahan_keluarga" value="<?php echo htmlspecialchars($kartu_keluarga['desa_kelurahan_keluarga']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">Kecamatan</label>
                            <input type="text" class="form-control" name="kecamatan_keluarga" value="<?php echo htmlspecialchars($kartu_keluarga['kecamatan_keluarga']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">Kabupaten/Kota</label>
                            <input type="text" class="form-control" name="kabupaten_kota_keluarga" value="<?php echo htmlspecialchars($kartu_keluarga['kabupaten_kota_keluarga']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">RT</label>
                            <input type="text" class="form-control" name="rt_keluarga" value="<?php echo htmlspecialchars($kartu_keluarga['rt_keluarga']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">RW</label>
                            <input type="text" class="form-control" name="rw_keluarga" value="<?php echo htmlspecialchars($kartu_keluarga['rw_keluarga']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">Kode Pos</label>
                            <input type="text" class="form-control" name="kode_pos_keluarga" value="<?php echo htmlspecialchars($kartu_keluarga['kode_pos_keluarga']) ?>" required>
                        </div>
                        
                    </div>
                  </div> 
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-danger btn-fw" data-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-primary btn-fw">Simpan</button>
                  <input type="hidden" name="id_keluarga" value="<?php echo htmlspecialchars($kartu_keluarga['id_keluarga']) ?>">
                </div>
              </form>
      </div>
  </div>
</div>
<?php endforeach ?>

<script>
    function confirmDelete(id_keluarga) {
        var confirmation = confirm("Apakah Anda yakin ingin menghapus data kartu keluarga ini?");
        if (confirmation) {
            window.location.href = "delete.php?id_keluarga=" + id_keluarga;
        }
    }
</script>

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

  <!-- Latest compiled and minified JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>

<!-- (Optional) Latest compiled and minified JavaScript translation files -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/i18n/defaults-*.min.js"></script>

<script>
  $(document).ready(function() {
    $('.selectpicker').selectpicker();
  })
</script>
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

