<?php
include('../../config/koneksi.php');

$jmlDataPerPage = 20;
$pageOn = ( isset($_GET["page"]) ) ? (int)$_GET["page"] : 1;
$dataFirst = ( $jmlDataPerPage * $pageOn ) - $jmlDataPerPage;

// Query untuk menghitung jumlah data
$queryCount = "SELECT COUNT(*) AS total FROM warga";
$resultCount = mysqli_query($db, $queryCount);
$rowCount = mysqli_fetch_assoc($resultCount);
$jmlData = $rowCount['total'];

$jmlPage = ceil($jmlData / $jmlDataPerPage);

// Query untuk mengambil data dengan pagination
$queryData = "SELECT *, TIMESTAMPDIFF(YEAR, `tanggal_lahir_warga`, CURDATE()) AS usia_warga 
FROM warga 
ORDER BY updated_at DESC 
LIMIT $dataFirst, $jmlDataPerPage;
";
$hasil = mysqli_query($db, $queryData);

$data_warga = array();

while ($row = mysqli_fetch_assoc($hasil)) {
  $data_warga[] = $row;
}

// Jangan lupa untuk menutup koneksi jika tidak diperlukan lagi
mysqli_close($db);
?>