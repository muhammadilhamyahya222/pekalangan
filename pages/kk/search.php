<?php
include_once('../../config/koneksi.php');

$keyword = $_GET["keyword"];

$query = "SELECT 
    * 
FROM 
    kartu_keluarga
    LEFT JOIN warga ON kartu_keluarga.id_kepala_keluarga = warga.id_warga
WHERE 
    kartu_keluarga.nomor_keluarga LIKE '%$keyword%' 
    OR warga.nama_warga LIKE '%$keyword%'
ORDER BY 
    warga.nama_warga;"; 

$hasil = mysqli_query($db, $query);

$data_kartu_keluarga = array();

while ($row = mysqli_fetch_assoc($hasil)) {
  $data_kartu_keluarga[] = $row;
}
?>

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
                                      <a class="dropdown-item" data-toggle="modal" data-target="#editKKModal<?php echo $kartu_keluarga['id_keluarga'] ?>">Ubah</a>
                                      <a class="dropdown-item" href="#" onclick="confirmDelete(<?php echo $kartu_keluarga['id_keluarga']; ?>)">Hapus</a>
                                    </div>
                                  </div>
                            </td>
                          </tr>
                          <?php endforeach ?>
                        </tbody>
                      </table>