<?php
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $nama = $_GET['username'];

   
    $sql = "DELETE FROM tb_user WHERE username='username'";

    if ($koneksi->query($sql) === TRUE) {
        echo "<div class='alert alert-info'>Data Berhasil Dihapus</div>";
        echo "<meta http-equiv='refresh' content='1;url=?page=user'>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $koneksi->error . "</div>";
    }
}