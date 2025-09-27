<?php
session_start();
if (!isset($_SESSION['user'])) {
  // jika user belum login
  header('Location: ../login');
  exit();
}

include_once('data-index.php');
include_once('../user/data-index.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Dashboard - Admin</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="../../vendors/feather/feather.css">
  <link rel="stylesheet" href="../../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="../../vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="../../vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="../../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" type="text/css" href="../../js/select.dataTables.min.css">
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
        <a class="navbar-brand brand-logo mr-5" href="index.php"><img src="../../images/logo-hitam.svg" class="mr-2" alt="logo"/></a>
        <a class="navbar-brand brand-logo-mini" href="index.php"><img src="../../images/logo-kecil.svg" alt="logo"/></a>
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
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="index.php">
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
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <h3 class="font-weight-bold">Welcome <?php echo $_SESSION['user']['nama_user'] ?></h3>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card tale-bg">
                <div class="card-people mt-auto">
                  <img src="../../images/dashboard/people.svg" alt="people">
                  <div class="weather-info">
                    <div class="d-flex">
                    <div>
                      <h2 id="weather-temp" class="mb-0 font-weight-normal"><i class="icon-sun mr-2"></i></h2>
                    </div>
                    <div class="ml-2">
                      <h4 id="weather-location" class="location font-weight-normal"></h4>
                      <h6 id="weather-country" class="font-weight-normal"></h6>
                    </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 grid-margin transparent">
              <div class="row">
                <div class="col-md-6 mb-4 stretch-card transparent">
                  <div class="card card-tale">
                    <div class="card-body">
                      <p class="mb-4">Total Warga</p>
                      <p class="fs-30 mb-2"><?php echo $jumlah_warga['total'] ?></p>
                      <p>Per Agustus 2024</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 mb-4 stretch-card transparent">
                  <div class="card card-dark-blue">
                    <div class="card-body">
                      <p class="mb-4">Total Kartu Keluarga</p>
                      <p class="fs-30 mb-2"><?php echo $jumlah_kartu_keluarga['total'] ?></p>
                      <p>Per Agustus 2024</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                  <div class="card card-light-blue">
                    <div class="card-body">
                      <p class="mb-4">Total Laki-Laki</p>
                      <p class="fs-30 mb-2"><?php echo $jumlah_warga_l['total'] ?></p>
                      <p>Per Agustus 2024</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 stretch-card transparent">
                  <div class="card card-light-danger">
                    <div class="card-body">
                      <p class="mb-4">Total Perempuan</p>
                      <p class="fs-30 mb-2"><?php echo $jumlah_warga_p['total'] ?></p>
                      <p>Per Agustus 2024</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card position-relative">
                <div class="card-body">
                <div class="row">
                  <div class="col-md-12 grid-margin stretch-card">
                    <div class="card position-relative">
                      <div class="card-body">
                        <div class="row">
                          <div class="col-md-12 col-xl-3 d-flex flex-column justify-content-start">
                            <div class="ml-xl-4 mt-3">
                              <p class="card-title"></p>
                              <h1 class="text-primary"><?php echo $jumlah_warga['total'] ?> Warga</h1>
                              <h3 class="font-weight-500 mb-xl-4 text-primary">Desa Pekalangan</h3>
                              <p class="mb-2 mb-xl-0">Warga di atas 17 tahun berjumlah <?php echo $jumlah_warga_ld_17['total'] ?> orang, dan di bawah 17 tahun berjumlah <?php echo $jumlah_warga_kd_17['total'] ?> orang. Janda berjumlah <?php echo $jumlah_warga_janda['total'] ?> orang.</p>
                            </div>  
                          </div>
                          <div class="col-md-12 col-xl-9">
                            <div class="row">
                              <div class="col-md-6 border-right">
                                <div class="table-responsive mb-3 mb-md-0 mt-3">
                                  <table class="table table-borderless report-table">
                                    <tr>
                                      <td class="text-muted">Wiraswasta</td>
                                      <td class="w-100 px-0">
                                        <div class="progress progress-md mx-4">
                                          <div class="progress-bar" role="progressbar" style="width: <?php echo $jumlah_warga_wiraswasta / 30 ?>%; background-color: #4B49AC;" aria-valuenow="<?php echo $jumlah_warga_wiraswasta ?>" aria-valuemin="0" aria-valuemax="<?php echo $jumlah_warga['total'] ?>"></div>
                                        </div>
                                      </td>
                                      <td><h5 class="font-weight-bold mb-0"><?php echo $jumlah_warga_wiraswasta ?></h5></td>
                                    </tr>
                                    <tr>
                                      <td class="text-muted">Tani</td>
                                      <td class="w-100 px-0">
                                        <div class="progress progress-md mx-4">
                                          <div class="progress-bar" role="progressbar" style="width: <?php echo $jumlah_warga_tani / 30 ?>%; background-color: #FFC100;" aria-valuenow="<?php echo $jumlah_warga_tani ?>" aria-valuemin="0" aria-valuemax="<?php echo $jumlah_warga['total'] ?>"></div>
                                        </div>
                                      </td>
                                      <td><h5 class="font-weight-bold mb-0"><?php echo $jumlah_warga_tani ?></h5></td>
                                    </tr>
                                    <tr>
                                      <td class="text-muted">IRT</td>
                                      <td class="w-100 px-0">
                                        <div class="progress progress-md mx-4">
                                          <div class="progress-bar" role="progressbar" style="width: <?php echo $jumlah_warga_irt / 30 ?>%;background-color: #F3797E;" aria-valuenow="<?php echo $jumlah_warga_irt ?>" aria-valuemin="0" aria-valuemax="<?php echo $jumlah_warga['total'] ?>"></div>
                                        </div>
                                      </td>
                                      <td><h5 class="font-weight-bold mb-0"><?php echo $jumlah_warga_irt ?></h5></td>
                                    </tr>
                                    <tr>
                                      <td class="text-muted">Buruh Harian</td>
                                      <td class="w-100 px-0">
                                        <div class="progress progress-md mx-4">
                                          <div class="progress-bar" role="progressbar" style="width: <?php echo $jumlah_warga_buruh / 30 ?>%; background-color: #7DA0FA;" aria-valuenow="<?php echo $jumlah_warga_buruh ?>" aria-valuemin="0" aria-valuemax="<?php echo $jumlah_warga['total'] ?>"></div>
                                        </div>
                                      </td>
                                      <td><h5 class="font-weight-bold mb-0"><?php echo $jumlah_warga_buruh ?></h5></td>
                                    </tr>
                                    <tr>
                                      <td class="text-muted">Belum Bekerja</td>
                                      <td class="w-100 px-0">
                                        <div class="progress progress-md mx-4">
                                          <div class="progress-bar" role="progressbar" style="width: <?php echo $jumlah_warga_belum / 30 ?>%; background-color: #7ED7C1;" aria-valuenow="<?php echo $jumlah_warga_belum ?>" aria-valuemin="0" aria-valuemax="<?php echo $jumlah_warga['total'] ?>"></div>
                                        </div>
                                      </td>
                                      <td><h5 class="font-weight-bold mb-0"><?php echo $jumlah_warga_belum ?></h5></td>
                                    </tr>
                                    <tr>
                                      <td class="text-muted">Lainnya</td>
                                      <td class="w-100 px-0">
                                        <div class="progress progress-md mx-4">
                                          <div class="progress-bar" role="progressbar" style="width: <?php echo $jumlah_warga_lainnya / 30 ?>%; background-color: #248AFD;" aria-valuenow="<?php echo $jumlah_warga_lainnya ?>" aria-valuemin="0" aria-valuemax="<?php echo $jumlah_warga['total'] ?>"></div>
                                        </div>
                                      </td>
                                      <td><h5 class="font-weight-bold mb-0"><?php echo $jumlah_warga_lainnya ?></h5></td>
                                    </tr>
                                  </table>
                                </div>
                              </div>
                              <div class="col-md-6 mt-3 d-flex justify-content-center align-items-center">
                                <canvas id="myChart" style="width: 100% !important; height: 250px;"></canvas>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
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

  <!-- Weather -->
<script>
  async function fetchWeather() {
    const apiKey = '6f092e245b37a86120798d63c67d61b9'; // Ganti dengan API key kamu
    const location = 'Bondowoso,ID';
    const url = `https://api.openweathermap.org/data/2.5/weather?q=${location}&appid=${apiKey}&units=metric`;

    try {
      const response = await fetch(url);
      const data = await response.json();

      if (data.cod === 200) {
        const temp = Math.round(data.main.temp);
        const city = data.name;
        const country = data.sys.country;

        document.getElementById('weather-temp').innerHTML = `<i class="icon-sun mr-2"></i>${temp}<sup>C</sup>`;
        document.getElementById('weather-location').textContent = city;
        document.getElementById('weather-country').textContent = country;
      } else {
        console.error('Error fetching weather data');
      }
    } catch (error) {
      console.error('Error:', error);
    }
  }

  document.addEventListener('DOMContentLoaded', fetchWeather);
</script>

  <!-- plugins:js -->
  <script src="../../vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="../../vendors/chart.js/Chart.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js" integrity="sha512-L0Shl7nXXzIlBSUUPpxrokqq4ojqgZFQczTYlGjzONGTDAcLremjwaWv5A+EDLnxhQzY5xUZPWLOLqYRkY0Cbw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script>
  if ($("#myChart").length) {
    var areaData = {
        labels: ["WIRASWASTA", "BURUH TANI/PERKEBUNAN", "MENGURUS RUMAH TANGGA", "BURUH HARIAN LEPAS", "BELUM BEKERJA", "LAINNYA"],
        datasets: [{
            data: [
                <?php echo number_format($persentase_wiraswasta, 2); ?>,
                <?php echo number_format($persentase_tani, 2); ?>,
                <?php echo number_format($persentase_rumah, 2); ?>,
                <?php echo number_format($persentase_buruh, 2); ?>,
                <?php echo number_format($persentase_belum, 2); ?>,
                <?php echo number_format($persentase_lainnya, 2); ?>
            ],
            backgroundColor: [
                "#4B49AC", "#FFC100", "#F3797E", "#7DA0FA", "#7ED7C1", "#248AFD",
            ],
            borderColor: "rgba(0,0,0,0)"
        }]
    };

    var areaOptions = {
        responsive: true,
        maintainAspectRatio: true,
        segmentShowStroke: false,
        cutoutPercentage: 78,
        elements: {
            arc: {
                borderWidth: 4
            }
        },
        legend: {
            display: false
        },
        tooltips: {
            enabled: true,
            callbacks: {
                label: function(tooltipItem, data) {
                    var dataset = data.datasets[tooltipItem.datasetIndex];
                    var value = dataset.data[tooltipItem.index];
                    var label = data.labels[tooltipItem.index];
                    return label + ': ' + value.toFixed(2) + '%'; // Menambahkan label dan persentase
                }
            }
        },
        legendCallback: function(chart) { 
            var text = [];
            return text.join("");
        },
    }

    var northAmericaChartPlugins = {
        beforeDraw: function(chart) {
            var width = chart.chart.width,
                height = chart.chart.height,
                ctx = chart.chart.ctx;

            ctx.restore();
            var fontSize = 3.125;
            ctx.font = "500 " + fontSize + "em sans-serif";
            ctx.textBaseline = "middle";
            ctx.fillStyle = "#13381B";

            var text = "<?php echo $total_warga ?>",
                textX = Math.round((width - ctx.measureText(text).width) / 2),
                textY = height / 2;

            ctx.fillText(text, textX, textY);
            ctx.save();
        }
    }

    var northAmericaChartCanvas = $("#myChart").get(0).getContext("2d");
    var northAmericaChart = new Chart(northAmericaChartCanvas, {
        type: 'doughnut',
        data: areaData,
        options: areaOptions,
        plugins: northAmericaChartPlugins
    });

    document.getElementById('north-america-legend').innerHTML = northAmericaChart.generateLegend();
}

</script>
  <!-- <script src="../../vendors/datatables.net/jquery.dataTables.js"></script> -->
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
  <!-- <script src="../../js/dashboard.js"></script> -->
  <script src="../../js/Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page-->
</body>

</html>

