<div class="row">
    <div class="col-md-12">
        <!-- Advanced Tables -->
        <div class="panel panel-primary">
            <div class="panel-heading">
                Data User
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Password</th>
                                <th>Nama</th>
                                <th>Level</th>
                                <th>Foto</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $sql = $koneksi->query("SELECT * FROM tb_user");
                            while ($data = $sql->fetch_assoc()) {
                            ?>
                            <tr class="odd gradeX">
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['username']; ?></td>
                                <td><?php echo $data['password']; ?></td>
                                <td><?php echo $data['nama']; ?></td>
                                <td><?php echo $data['level']; ?></td>
                                <td><img src="assets/<?php echo $data['foto']; ?>" width="60px" /></td>
                                <td>
                                    <a href="?page=user&action=delete&username=<?php echo $data['username']; ?>"
                                        class="btn btn-danger"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tombol Tambah Data -->
            <div class="panel-body">
                <button class="btn btn-success btn-lg" data-toggle="modal" data-target="#myModal">
                    Tambah Data
                </button>
                <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal"
                                    aria-hidden="true">&times;</button>
                                <h4 class="modal-title" id="myModalLabel">Form Tambah Data</h4>
                            </div>
                            <div class="panel-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Username</label>
                                        <input class="form-control" name="username" required />
                                    </div>

                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" class="form-control" name="password" required />
                                    </div>

                                    <div class="form-group">
                                        <label>Nama</label>
                                        <input class="form-control" name="nama" required />
                                    </div>

                                    <div class="form-group">
                                        <label>Level</label>
                                        <input type="text" class="form-control" name="level">
                                    </div>

                                    <div class="form-group">
                                        <label>Foto</label>
                                        <input type="file" class="form-control" name="foto" accept="image/*" required />
                                    </div>

                                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                // Proses tambah data
                if (isset($_POST['simpan'])) {
                    $username = $_POST['username'];
                    $password = $_POST['password'];
                    $nama = $_POST['nama'];
                    $level = $_POST['level'];

                    // Handle file upload
                    $foto = $_FILES['foto']['name'];
                    $lokasi_foto = $_FILES['foto']['tmp_name'];
                    $folder_tujuan = "assets/";
                    $nama_file_baru = uniqid() . '_' . $foto;

                    // Pindahkan file ke folder tujuan
                    move_uploaded_file($lokasi_foto, $folder_tujuan . $nama_file_baru);

                    // Insert ke database
                    $sql = $koneksi->query("INSERT INTO tb_user (username, password, nama, level, foto) 
                            VALUES ('$username', '$password', '$nama', '$level', '$nama_file_baru')");

                    if ($sql) {
                        echo "<script>alert('Data berhasil disimpan!');window.location.href='?page=user';</script>";
                    } else {
                        echo "<script>alert('Data gagal disimpan!');</script>";
                    }
                }

                // Proses hapus data
                if (isset($_GET['action']) && $_GET['action'] == 'delete') {
                    $username = $_GET['username']; // Menggunakan username untuk hapus

                    // Query untuk mendapatkan nama file foto
                    $sql_get_foto = $koneksi->query("SELECT foto FROM tb_user WHERE username='$username'");
                    $data_foto = $sql_get_foto->fetch_assoc();
                    $foto = $data_foto['foto'];

                    // Hapus file foto dari folder
                    if (file_exists("assets/" . $foto)) {
                        unlink("assets/" . $foto);
                    }

                    // Hapus data dari database
                    $sql_delete = $koneksi->query("DELETE FROM tb_user WHERE username='$username'");

                    if ($sql_delete) {
                        echo "<script>alert('Data berhasil dihapus!');window.location.href='?page=user';</script>";
                    } else {
                        echo "<script>alert('Data gagal dihapus!');</script>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>