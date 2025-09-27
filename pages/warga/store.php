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

$id_user = $_SESSION['user']['id_user'];

// Cek apakah NIK sudah ada di database
$query_check_nik = "SELECT COUNT(*) AS total FROM warga WHERE nik_warga = '$nik_warga'";
$hasil_check_nik = mysqli_query($db, $query_check_nik);
$row_check_nik = mysqli_fetch_assoc($hasil_check_nik);

if ($row_check_nik['total'] > 0) {
  echo "<script>window.alert('NIK sudah ada, tidak dapat menambahkan data baru!'); window.location.href='create.php'</script>";
  exit();
}

// masukkan ke database
$query = "INSERT INTO warga (id_warga, nik_warga, nama_warga, tempat_lahir_warga, tanggal_lahir_warga, jenis_kelamin_warga, agama_warga, pendidikan_terakhir_warga, pekerjaan_warga, status_perkawinan_warga, warga_negara, faskes, id_user, created_at, updated_at) VALUES (NULL, '$nik_warga', '$nama_warga', '$tempat_lahir_warga', '$tanggal_lahir_warga', '$jenis_kelamin_warga', '$agama_warga', '$pendidikan_terakhir_warga', '$pekerjaan_warga', '$status_perkawinan_warga', '$warga_negara', '$faskes', '$id_user', CURRENT_TIMESTAMP, '0000-00-00 00:00:00.000000');";

$hasil = mysqli_query($db, $query);

// cek keberhasilan pendambahan data
if ($hasil == true) {
  echo "<script>window.alert('Tambah warga berhasil'); window.location.href='warga.php'</script>";
} else {
  echo "<script>window.alert('Tambah warga gagal!'); window.location.href='warga.php'</script>";
}
?>
