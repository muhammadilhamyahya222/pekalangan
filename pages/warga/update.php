<?php
session_start();
if (!isset($_SESSION['user'])) {
  // jika user belum login
  header('Location: ../login');
  exit();
}

include('../../config/koneksi.php');

// ambil data dari form
$nama_warga = htmlspecialchars($_POST['nama_warga']);
$nik_warga = htmlspecialchars($_POST['nik_warga']);
$jenis_kelamin_warga = htmlspecialchars($_POST['jenis_kelamin_warga']);
$tempat_lahir_warga = htmlspecialchars($_POST['tempat_lahir_warga']);
$tanggal_lahir_warga = htmlspecialchars($_POST['tanggal_lahir_warga']);
$agama_warga = htmlspecialchars($_POST['agama_warga']);
$pendidikan_terakhir_warga = htmlspecialchars($_POST['pendidikan_terakhir_warga']);
$pekerjaan_warga = htmlspecialchars($_POST['pekerjaan_warga']);
$status_perkawinan_warga = htmlspecialchars($_POST['status_perkawinan_warga']);
$warga_negara = htmlspecialchars($_POST['warga_negara']);
$faskes = htmlspecialchars($_POST['faskes']);

$id_warga = htmlspecialchars($_POST['id_warga']);

$id_user = $_SESSION['user']['id_user'];

// update database

$query = "UPDATE warga SET nik_warga = '$nik_warga', nama_warga = '$nama_warga', tempat_lahir_warga = '$tempat_lahir_warga', tanggal_lahir_warga = '$tanggal_lahir_warga', jenis_kelamin_warga = '$jenis_kelamin_warga', agama_warga = '$agama_warga', pendidikan_terakhir_warga = '$pendidikan_terakhir_warga', pekerjaan_warga = '$pekerjaan_warga', status_perkawinan_warga = '$status_perkawinan_warga', warga_negara = '$warga_negara', faskes = '$faskes', updated_at = CURRENT_TIMESTAMP WHERE warga.id_warga = $id_warga;";

$hasil = mysqli_query($db, $query);

// cek keberhasilan pendambahan data
if ($hasil == true) {
  echo "<script>window.alert('Ubah data warga berhasil'); window.location.href='warga.php'</script>";
} else {
  echo "<script>window.alert('Ubah data warga gagal!'); window.location.href='warga.php'</script>";
}
