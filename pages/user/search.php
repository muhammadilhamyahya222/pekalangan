<?php
include_once('../../config/koneksi.php');

$keyword = $_GET["keyword"];

$query = "SELECT * FROM 
    user WHERE 
    nama_user LIKE '%$keyword%' 
    OR username_user LIKE '%$keyword%' OR status_user LIKE '%$keyword%'
ORDER BY 
    nama_user;"; 

$hasil = mysqli_query($db, $query);

$data_user = array();

while ($row = mysqli_fetch_assoc($hasil)) {
  $data_user[] = $row;
}
?>

<table class="table table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Nama User</th>
                            <th>Username</th>
                            <th>Status</th>
                            <th>Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php $nomor = 1; ?>
                        <?php foreach ($data_user as $user) : ?>
                          <tr>
                            <td><?php echo $nomor++ ?>.</td>
                            <td><?php echo $user['nama_user'] ?></td>
                            <td><?php echo $user['username_user'] ?></td>
                            <td><?php echo $user['status_user'] ?></td>
                            <td>
                            <div class="dropdown" style="cursor: pointer;">
                                    <button class="btn btn-danger btn-sm dropdown-toggle" type="button" id="dropdownMenuSizeButton3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton3">
                                      <a class="dropdown-item" href="show.php?id_user=<?php echo $user['id_user'] ?>">Detail</a>
                                      <a class="dropdown-item" data-toggle="modal" data-target="#editUserModal<?php echo $user['id_user']; ?>">Ubah</a>
                                      <a class="dropdown-item" href="delete.php?id_user=<?php echo $user['id_user'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                    </div>
                                  </div>
                            </td>
                          </tr>
                        <?php endforeach ?>
                        </tbody>
                      </table>