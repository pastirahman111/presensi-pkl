<?php
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $nama = $_GET['nama']; // Mengambil nama dari URL

    // Query untuk menghapus data berdasarkan nama
    $sql = "DELETE FROM kas WHERE nama='$nama'";

    if ($koneksi->query($sql) === TRUE) {
        echo "<div class='alert alert-info'>Data Berhasil Dihapus</div>";
        echo "<meta http-equiv='refresh' content='1;url=?page=keluar'>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $koneksi->error . "</div>";
    }
}