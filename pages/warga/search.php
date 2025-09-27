<?php
include_once('../../config/koneksi.php');

$jmlDataPerPage = 20;
$pageOn = ( isset($_GET["page"]) ) ? (int)$_GET["page"] : 1;
$dataFirst = ( $jmlDataPerPage * $pageOn ) - $jmlDataPerPage;

// Query untuk menghitung jumlah data
$queryCount = "SELECT COUNT(*) AS total FROM warga";
$resultCount = mysqli_query($db, $queryCount);
$rowCount = mysqli_fetch_assoc($resultCount);
$jmlData = $rowCount['total'];

$jmlPage = ceil($jmlData / $jmlDataPerPage);
$keyword = $_GET["keyword"];

$query = "SELECT 
    *, 
    TIMESTAMPDIFF(YEAR, `tanggal_lahir_warga`, CURDATE()) AS usia_warga
FROM 
    warga
WHERE 
    nama_warga LIKE '%$keyword%' 
    OR nik_warga LIKE '%$keyword%'
ORDER BY 
    nama_warga LIMIT $dataFirst, $jmlDataPerPage"; 

$hasil = mysqli_query($db, $query);

$data_warga = array();

while ($row = mysqli_fetch_assoc($hasil)) {
  $data_warga[] = $row;
}
?>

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
