<?php
include('../../config/koneksi.php');

// hitung warga
$query_warga = "SELECT COUNT(*) AS total FROM warga";
$hasil_warga = mysqli_query($db, $query_warga);
$jumlah_warga = mysqli_fetch_assoc($hasil_warga);

// hitung kartu keluarga
$query_kartu_keluarga = "SELECT COUNT(*) AS total FROM kartu_keluarga";
$hasil_kartu_keluarga = mysqli_query($db, $query_kartu_keluarga);
$jumlah_kartu_keluarga = mysqli_fetch_assoc($hasil_kartu_keluarga);

// hitung warga laki-laki
$query_warga_l = "SELECT COUNT(*) AS total FROM warga WHERE jenis_kelamin_warga = 'L'";
$hasil_warga_l = mysqli_query($db, $query_warga_l);
$jumlah_warga_l = mysqli_fetch_assoc($hasil_warga_l);

// hitung warga laki-laki
$query_warga_p = "SELECT COUNT(*) AS total FROM warga WHERE jenis_kelamin_warga = 'P'";
$hasil_warga_p = mysqli_query($db, $query_warga_p);
$jumlah_warga_p = mysqli_fetch_assoc($hasil_warga_p);

// Query untuk menghitung jumlah warga perempuan yang berstatus janda
$query_warga_janda = "SELECT COUNT(*) AS total 
                  FROM warga 
                  WHERE jenis_kelamin_warga = 'P'
                    AND status_perkawinan_warga IN ('Cerai Mati', 'Cerai Hidup')";
$hasil_warga_janda = mysqli_query($db, $query_warga_janda);
$jumlah_warga_janda = mysqli_fetch_assoc($hasil_warga_janda);

// jumlah wiraswasta 
$query_warga_wiraswasta = "SELECT COUNT(*) as total_wiraswasta FROM warga WHERE pekerjaan_warga='WIRASWASTA'";
$hasil_warga_wiraswasta = mysqli_query($db, $query_warga_wiraswasta);
$data = mysqli_fetch_assoc($hasil_warga_wiraswasta);
    // Akses nilai total_wiraswasta dari hasil query
$jumlah_warga_wiraswasta = $data['total_wiraswasta'];

// jumlah tani 
$query_warga_tani = "SELECT COUNT(*) as total_tani FROM warga WHERE pekerjaan_warga LIKE '%TANI%' OR pekerjaan_warga LIKE '%KEBUN%'";
$hasil_warga_tani = mysqli_query($db, $query_warga_tani);
$data = mysqli_fetch_assoc($hasil_warga_tani);
    // Akses nilai total_wiraswasta dari hasil query
$jumlah_warga_tani = $data['total_tani'];

// jumlah irt 
$query_warga_irt = "SELECT COUNT(*) as total_irt FROM warga WHERE pekerjaan_warga LIKE '%RUMAH%'";
$hasil_warga_irt = mysqli_query($db, $query_warga_irt);
$data = mysqli_fetch_assoc($hasil_warga_irt);
    // Akses nilai total_wiraswasta dari hasil query
$jumlah_warga_irt = $data['total_irt'];

// jumlah buruh 
$query_warga_buruh = "SELECT COUNT(*) as total_buruh FROM warga WHERE pekerjaan_warga='BURUH HARIAN LEPAS'";
$hasil_warga_buruh = mysqli_query($db, $query_warga_buruh);
$data = mysqli_fetch_assoc($hasil_warga_buruh);
    // Akses nilai total_wiraswasta dari hasil query
$jumlah_warga_buruh = $data['total_buruh'];

// jumlah belum 
$query_warga_belum = "SELECT COUNT(*) AS total_belum
FROM warga
WHERE (pekerjaan_warga = '-' 
    OR pekerjaan_warga LIKE '%BELUM%' 
    OR pekerjaan_warga LIKE '%PELAJAR%')
    AND TIMESTAMPDIFF(YEAR, `tanggal_lahir_warga`, CURDATE()) > 15;
";
$hasil_warga_belum = mysqli_query($db, $query_warga_belum);
$data = mysqli_fetch_assoc($hasil_warga_belum);
    // Akses nilai total_wiraswasta dari hasil query
$jumlah_warga_belum = $data['total_belum'];

// jumlah lainnya 
$query_warga_lainnya = "SELECT COUNT(*) as total_lainnya FROM warga WHERE pekerjaan_warga NOT IN (
                        'BURUH HARIAN LEPAS', 
                        'WIRASWASTA',
                        '-'
                    ) 
                    AND pekerjaan_warga NOT LIKE '%TANI%' 
                    AND pekerjaan_warga NOT LIKE '%KEBUN%' 
                    AND pekerjaan_warga NOT LIKE '%RUMAH%' 
                    AND pekerjaan_warga NOT LIKE '%BELUM%' 
                    AND pekerjaan_warga NOT LIKE '%PELAJAR%'";
$hasil_warga_lainnya = mysqli_query($db, $query_warga_lainnya);
$data = mysqli_fetch_assoc($hasil_warga_lainnya);
    // Akses nilai total_wiraswasta dari hasil query
$jumlah_warga_lainnya = $data['total_lainnya'];

// hitung warga lebih dari 17 tahun
$query_warga_ld_17 = "SELECT COUNT(*) AS total FROM warga WHERE TIMESTAMPDIFF(YEAR, tanggal_lahir_warga, CURDATE()) >= 17 AND tanggal_lahir_warga != '0000-00-00'";
$hasil_warga_ld_17 = mysqli_query($db, $query_warga_ld_17);
$jumlah_warga_ld_17 = mysqli_fetch_assoc($hasil_warga_ld_17);

// hitung warga kurang dari 17 tahun
$query_warga_kd_17 = "SELECT COUNT(*) AS total FROM warga WHERE TIMESTAMPDIFF(YEAR, tanggal_lahir_warga, CURDATE()) < 17 AND tanggal_lahir_warga != '0000-00-00'";
$hasil_warga_kd_17 = mysqli_query($db, $query_warga_kd_17);
$jumlah_warga_kd_17 = mysqli_fetch_assoc($hasil_warga_kd_17);

// chart 
// Hitung total warga
$query_total = "SELECT COUNT(*) FROM warga";
$hasil_total = mysqli_query($db, $query_total);
$total_warga = $hasil_total ? mysqli_fetch_array($hasil_total)[0] : 0;

// Hitung persentase untuk setiap kategori
function getPersentase($query, $total_warga) {
    global $db;
    $hasilW = mysqli_query($db, $query);
    $num_rows = $hasilW ? mysqli_fetch_array($hasilW)[0] : 0;
    return $total_warga ? ($num_rows / $total_warga) * 100 : 0;
}

$persentase_wiraswasta = getPersentase("SELECT COUNT(*) FROM warga WHERE pekerjaan_warga='WIRASWASTA'", $total_warga);
$persentase_tani = getPersentase("SELECT COUNT(*) FROM warga WHERE pekerjaan_warga LIKE '%TANI%' OR pekerjaan_warga LIKE '%KEBUN%'", $total_warga);
$persentase_rumah = getPersentase("SELECT COUNT(*) FROM warga WHERE pekerjaan_warga LIKE '%RUMAH%'", $total_warga);
$persentase_buruh = getPersentase("SELECT COUNT(*) FROM warga WHERE pekerjaan_warga='BURUH HARIAN LEPAS'", $total_warga);
$persentase_belum = getPersentase("SELECT COUNT(*) FROM warga WHERE pekerjaan_warga='-' OR pekerjaan_warga LIKE '%BELUM%' OR pekerjaan_warga LIKE '%PELAJAR%'", $total_warga);
$persentase_lainnya = getPersentase("
    SELECT COUNT(*) 
    FROM warga 
    WHERE pekerjaan_warga NOT IN (
        'BURUH HARIAN LEPAS', 
        'WIRASWASTA',
        '-'
    ) 
    AND pekerjaan_warga NOT LIKE '%TANI%' 
    AND pekerjaan_warga NOT LIKE '%KEBUN%' 
    AND pekerjaan_warga NOT LIKE '%RUMAH%' 
    AND pekerjaan_warga NOT LIKE '%BELUM%' 
    AND pekerjaan_warga NOT LIKE '%PELAJAR%'", $total_warga);