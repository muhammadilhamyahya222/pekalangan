<?php
session_start();
if (!isset($_SESSION['user'])) {
  // jika user belum login
  header('Location: ../login');
  exit();
}

include('../../config/koneksi.php');

// ambil data dari form
$id_keluarga = htmlspecialchars($_POST['id_keluarga']);
$nomor_keluarga = htmlspecialchars($_POST['nomor_keluarga']);
$id_kepala_keluarga = htmlspecialchars($_POST['id_kepala_keluarga']);
$dusun_keluarga = htmlspecialchars($_POST['dusun_keluarga']);
$desa_kelurahan_keluarga = htmlspecialchars($_POST['desa_kelurahan_keluarga']);
$kecamatan_keluarga = htmlspecialchars($_POST['kecamatan_keluarga']);
$kabupaten_kota_keluarga = htmlspecialchars($_POST['kabupaten_kota_keluarga']);
$rt_keluarga = htmlspecialchars($_POST['rt_keluarga']);
$rw_keluarga = htmlspecialchars($_POST['rw_keluarga']);
$kode_pos_keluarga = htmlspecialchars($_POST['kode_pos_keluarga']);
$aset = htmlspecialchars($_POST['aset']);
$bantuan = htmlspecialchars($_POST['bantuan']);
$nohp = htmlspecialchars($_POST['nohp']);
$foto_kartu_keluarga = htmlspecialchars($_POST['foto_kartu_keluarga']);
$foto_rumah = htmlspecialchars($_POST['foto_rumah']);
$jamban = htmlspecialchars($_POST['jamban']);
$id_user = $_SESSION['user']['id_user'];

// Direktori tujuan untuk menyimpan gambar
// $target_dir_kk = "assets/fotokk/";
// $target_dir_rumah = "assets/fotorumah/";

// Ambil data lama untuk foto jika ada perubahan
// $query_old = "SELECT * FROM kartu_keluarga WHERE id_keluarga = $id_keluarga";
// $hasil_old = mysqli_query($db, $query_old);
// $data_keluarga = mysqli_fetch_assoc($hasil_old);

// Memproses unggahan foto kartu keluarga
// $foto_kartu_keluarga = $data_keluarga['foto_kartu_keluarga'];
// if (!empty($_FILES["foto_kartu_keluarga"]["name"])) {
//     $target_file_kk = $target_dir_kk . basename($_FILES["foto_kartu_keluarga"]["name"]);
//     $imageFileType_kk = strtolower(pathinfo($target_file_kk, PATHINFO_EXTENSION));
//     $check_kk = getimagesize($_FILES["foto_kartu_keluarga"]["tmp_name"]);
    
//     if ($check_kk !== false) {
//         if (move_uploaded_file($_FILES["foto_kartu_keluarga"]["tmp_name"], $target_file_kk)) {
//             $foto_kartu_keluarga = htmlspecialchars(basename($_FILES["foto_kartu_keluarga"]["name"]));
//         } else {
//             echo "<script>window.alert('Gagal mengunggah foto kartu keluarga'); window.location.href='kk.php?id_keluarga=$id_keluarga'</script>";
//             exit();
//         }
//     } else {
//         echo "<script>window.alert('File yang diunggah bukan gambar'); window.location.href='kk.php?id_keluarga=$id_keluarga'</script>";
//         exit();
//     }
// }

// Memproses unggahan foto rumah
// $foto_rumah = $data_keluarga['foto_rumah'];
// if (!empty($_FILES["foto_rumah"]["name"])) {
//     $target_file_rumah = $target_dir_rumah . basename($_FILES["foto_rumah"]["name"]);
//     $imageFileType_rumah = strtolower(pathinfo($target_file_rumah, PATHINFO_EXTENSION));
//     $check_rumah = getimagesize($_FILES["foto_rumah"]["tmp_name"]);
    
//     if ($check_rumah !== false) {
//         if (move_uploaded_file($_FILES["foto_rumah"]["tmp_name"], $target_file_rumah)) {
//             $foto_rumah = htmlspecialchars(basename($_FILES["foto_rumah"]["name"]));
//         } else {
//             echo "<script>window.alert('Gagal mengunggah foto rumah'); window.location.href='kk.php?id_keluarga=$id_keluarga'</script>";
//             exit();
//         }
//     } else {
//         echo "<script>window.alert('File yang diunggah bukan gambar'); window.location.href='kk.php?id_keluarga=$id_keluarga'</script>";
//         exit();
//     }
// }

// Query untuk mengupdate data
$query = "UPDATE kartu_keluarga SET nomor_keluarga = '$nomor_keluarga', id_kepala_keluarga = '$id_kepala_keluarga', dusun_keluarga = '$dusun_keluarga', desa_kelurahan_keluarga = '$desa_kelurahan_keluarga', kecamatan_keluarga = '$kecamatan_keluarga', kabupaten_kota_keluarga = '$kabupaten_kota_keluarga', rt_keluarga = '$rt_keluarga', rw_keluarga = '$rw_keluarga', kode_pos_keluarga = '$kode_pos_keluarga', aset = '$aset', bantuan = '$bantuan', nohp = '$nohp', jamban = '$jamban', foto_kartu_keluarga = '$foto_kartu_keluarga', foto_rumah = '$foto_rumah', id_user = '$id_user', updated_at = CURRENT_TIMESTAMP WHERE id_keluarga = $id_keluarga";

$hasil = mysqli_query($db, $query);

// Cek keberhasilan update data
if ($hasil == true) {
    echo "<script>window.alert('Update kartu keluarga berhasil'); window.location.href='kk.php?id_keluarga=$id_keluarga'</script>";
} else {
    echo "<script>window.alert('Update kartu keluarga gagal!'); window.location.href='kk.php?id_keluarga=$id_keluarga'</script>";
}
?>
