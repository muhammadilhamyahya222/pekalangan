<?php
session_start();
if (!isset($_SESSION['user'])) {
    // jika user belum login
    header('Location: ../login');
    exit();
}

include('../../config/koneksi.php');

// ambil data dari form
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

// Cek apakah nomor_keluarga sudah ada di database
$query_check = "SELECT * FROM kartu_keluarga WHERE nomor_keluarga = '$nomor_keluarga'";
$result_check = mysqli_query($db, $query_check);

if (mysqli_num_rows($result_check) > 0) {
    echo "<script>window.alert('Nomor Kartu Keluarga sudah ada!'); window.location.href='kk.php'</script>";
    exit();
}

// Direktori tujuan untuk menyimpan gambar
// $target_dir_kk = "assets/fotokk/";
// $target_dir_rumah = "assets/fotorumah/";

// Memproses unggahan foto kartu keluarga
// $foto_kartu_keluarga = "";
// if (!empty($_FILES["foto_kartu_keluarga"]["name"])) {
//     $target_file_kk = $target_dir_kk . basename($_FILES["foto_kartu_keluarga"]["name"]);
//     $imageFileType_kk = strtolower(pathinfo($target_file_kk, PATHINFO_EXTENSION));
//     $check_kk = getimagesize($_FILES["foto_kartu_keluarga"]["tmp_name"]);
    
//     if ($check_kk !== false) {
//         if (move_uploaded_file($_FILES["foto_kartu_keluarga"]["tmp_name"], $target_file_kk)) {
//             $foto_kartu_keluarga = htmlspecialchars(basename($_FILES["foto_kartu_keluarga"]["name"]));
//         } else {
//             echo "<script>window.alert('Gagal mengunggah foto kartu keluarga'); window.location.href='kk.php'</script>";
//             exit();
//         }
//     } else {
//         echo "<script>window.alert('File yang diunggah bukan gambar'); window.location.href='kk.php'</script>";
//         exit();
//     }
// }

// Memproses unggahan foto rumah
// $foto_rumah = "";
// if (!empty($_FILES["foto_rumah"]["name"])) {
//     $target_file_rumah = $target_dir_rumah . basename($_FILES["foto_rumah"]["name"]);
//     $imageFileType_rumah = strtolower(pathinfo($target_file_rumah, PATHINFO_EXTENSION));
//     $check_rumah = getimagesize($_FILES["foto_rumah"]["tmp_name"]);
    
//     if ($check_rumah !== false) {
//         if (move_uploaded_file($_FILES["foto_rumah"]["tmp_name"], $target_file_rumah)) {
//             $foto_rumah = htmlspecialchars(basename($_FILES["foto_rumah"]["name"]));
//         } else {
//             echo "<script>window.alert('Gagal mengunggah foto rumah'); window.location.href='kk.php'</script>";
//             exit();
//         }
//     } else {
//         echo "<script>window.alert('File yang diunggah bukan gambar'); window.location.href='kk.php'</script>";
//         exit();
//     }
// }

// masukkan ke database
$query = "INSERT INTO kartu_keluarga (id_keluarga, nomor_keluarga, id_kepala_keluarga, dusun_keluarga, desa_kelurahan_keluarga, kecamatan_keluarga, kabupaten_kota_keluarga, rt_keluarga, rw_keluarga, kode_pos_keluarga, aset, bantuan, nohp, jamban, foto_kartu_keluarga, foto_rumah, id_user, created_at, updated_at) VALUES (NULL, '$nomor_keluarga', '$id_kepala_keluarga', '$dusun_keluarga', '$desa_kelurahan_keluarga', '$kecamatan_keluarga', '$kabupaten_kota_keluarga', '$rt_keluarga', '$rw_keluarga', '$kode_pos_keluarga', '$aset', '$bantuan', '$nohp', '$jamban' ,'$foto_kartu_keluarga', '$foto_rumah', '$id_user', CURRENT_TIMESTAMP, '0000-00-00 00:00:00.000000');";

$hasil = mysqli_query($db, $query);

// cek keberhasilan pendambahan data
if ($hasil == true) {
    echo "<script>window.alert('Tambah kartu keluarga berhasil'); window.location.href='kk.php'</script>";
} else {
    echo "<script>window.alert('Tambah kartu keluarga gagal!'); window.location.href='kk.php'</script>";
}
?>
