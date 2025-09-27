<?php
include('../../config/koneksi.php');

$jmlDataPerPage = 20;
$pageOn = ( isset($_GET["page"]) ) ? (int)$_GET["page"] : 1;
$dataFirst = ( $jmlDataPerPage * $pageOn ) - $jmlDataPerPage;

// Query untuk menghitung jumlah data
$queryCount = "SELECT COUNT(*) AS total FROM kartu_keluarga";
$resultCount = mysqli_query($db, $queryCount);
$rowCount = mysqli_fetch_assoc($resultCount);
$jmlData = $rowCount['total'];

$jmlPage = ceil($jmlData / $jmlDataPerPage);

// ambil dari database
$queryData = "SELECT * FROM kartu_keluarga LEFT JOIN warga ON kartu_keluarga.id_kepala_keluarga = warga.id_warga ORDER BY kartu_keluarga.updated_at DESC LIMIT $dataFirst, $jmlDataPerPage";

$hasil = mysqli_query($db, $queryData);

$data_kartu_keluarga = array();

while ($row = mysqli_fetch_assoc($hasil)) {
  $data_kartu_keluarga[] = $row;
}

// hitung kartu keluarga
$query_jumlah_kartu_keluarga = "SELECT COUNT(*) AS total FROM kartu_keluarga";
$hasil_jumlah_kartu_keluarga = mysqli_query($db, $query_jumlah_kartu_keluarga);
$jumlah_kartu_keluarga = mysqli_fetch_assoc($hasil_jumlah_kartu_keluarga);
