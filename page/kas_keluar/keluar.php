        <div class="row">
            <div class="col-md-12">
                <!-- Advanced Tables -->
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        Data Kas Keluar
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Keterangan</th>
                                        <th>Tanggal</th>
                                        <th>Jumlah</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $total = 0;


                                    

                                    // Query untuk menampilkan data
                                    $sql = $koneksi->query("SELECT * FROM kas WHERE jenis = 'keluar'");
                                    while ($data = $sql->fetch_assoc()) {
                                    ?>
                                    <tr class="odd gradeX">
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $data['nama']; ?></td>
                                        <td><?php echo $data['keterangan']; ?></td>
                                        <td><?php echo date('d F Y', strtotime($data['tgl'])); ?></td>
                                        <td align="right"><?php echo number_format($data['keluar']) . ",-"; ?></td>
                                        <td>
                                            <a href="#" id="edit_data" data-toggle="modal" data-target="#edit"
                                                data-nama="<?php echo $data['nama']; ?>"
                                                data-ket="<?php echo $data['keterangan']; ?>"
                                                data-tgl="<?php echo $data['tgl']; ?>"
                                                data-jml="<?php echo $data['keluar']; ?>" class="btn btn-info"><i
                                                    class="fa fa-edit"></i> Edit</a>
                                            <a onclick="return confirm('Yakin Ingin Menghapus Data Ini.......???? ')"
                                                href="?page=keluar&aksi=hapus&nama=<?php echo $data['nama']; ?>"
                                                class="btn btn-danger"><i class="fa fa-trash"></i> Hapus</a>
                                        </td>
                                    </tr>
                                    <?php
                                        $total += $data['keluar'];
                                    }
                                    ?>
                                </tbody>
                                <tr>
                                    <th colspan="4" style="text-align: center; font-size: 20px;">Total Kas Keluar</th>
                                    <th style="font-size: 17px; text-align: right;">
                                        <?php echo "Rp." . number_format($total) . ",-"; ?>
                                    </th>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!---halaman tambah--->
                    <div class="panel-body">
                        <button class="btn btn-success btn-lg" data-toggle="modal" data-target="#myModal">
                            Tambah Data
                        </button>
                        <button class="btn btn-primary btn-lg" onclick="printTable()">
                            Cetak Data
                        </button>
                        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-hidden="true">&times;</button>
                                        <div class="modal-title" id="myModalLabel">
                                            Form Tambah Data
                                        </div>
                                    </div>
                                    <div class="modal-body">
                                        <form role="form" method="POST">
                                            <div class="form-group">
                                                <label>Nama</label>
                                                <input class="form-control" name="nama" placeholder="Input nama "
                                                    required />
                                            </div>

                                            <div class="form-group">
                                                <label>Keterangan</label>
                                                <textarea class="form-control" rows="3" name="ket" required></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label>Tanggal</label>
                                                <input class="form-control" type="date" name="tgl" required />
                                            </div>

                                            <div class="form-group">
                                                <label>Jumlah</label>
                                                <input class="form-control" name="jml" type="number" required />
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">Batal</button>
                                                <input type="submit" name="simpan" value="Simpan"
                                                    class="btn btn-primary">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php
                        // Proses insert
                        if (isset($_POST['simpan'])) {
                            $nama = $_POST['nama'];
                            $ket = $_POST['ket'];
                            $tgl = $_POST['tgl'];
                            $jml = $_POST['jml'];

                            // Query untuk insert data kas keluar
                            $sql = "INSERT INTO kas (nama, keterangan, tgl, keluar, jumlah, jenis) 
                            VALUES ('$nama', '$ket', '$tgl', '$jml', '$jml', 'keluar')";

                            if ($koneksi->query($sql) === TRUE) {
                                echo "<div class='alert alert-info'>Data Berhasil Disimpan</div>";
                                echo "<meta http-equiv='refresh' content='1;url=?page=keluar'>";
                            } else {
                                echo "<div class='alert alert-danger'>Error: " . $koneksi->error . "</div>";
                            }
                        }
                        ?>


                        <!---akhir halaman tambah--->
                        <!---halaman ubah--->
                        <div class="panel-body">
                            <div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Form Ubah Data</h4>
                                        </div>
                                        <div class="modal-body" id="modal_edit">
                                            <form role="form" method="POST">
                                                <div class="form-group">
                                                    <label>Nama</label>
                                                    <input class="form-control" name="nama" id="nama" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Keterangan</label>
                                                    <textarea class="form-control" rows="3" name="ket" id="ket"
                                                        required></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label>Tanggal</label>
                                                    <input class="form-control" type="date" name="tgl" id="tgl"
                                                        required />
                                                </div>
                                                <div class="form-group">
                                                    <label>Jumlah</label>
                                                    <input class="form-control" name="jml" type="number" id="jml"
                                                        required />
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">Batal</button>
                                                    <input type="submit" name="ubah" value="Ubah"
                                                        class="btn btn-primary">
                                                </div>
                                            </form>
                                            <?php
                                            if (isset($_POST['ubah'])) {
                                                $nama = $_POST['nama'];
                                                $ket = $_POST['ket'];
                                                $tgl = $_POST['tgl'];
                                                $jml = $_POST['jml'];

                                                $sql = "UPDATE kas SET keterangan='$ket', tgl='$tgl', keluar='$jml' WHERE nama='$nama'";

                                                if ($koneksi->query($sql) === TRUE) {
                                                    echo "<div class=' alert-info'>Data Berhasil Diubah</div>";
                                                    echo "<meta http-equiv='refresh' content='1;url=?page=keluar'>";
                                                } else {
                                                    echo "<div class='alert alert-danger'>Error: " . $koneksi->error . "</div>";
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script src="assets/js/jquery-1.10.2.js"></script>

                            <script type="text/javascript">
                            $(document).on("click", "#edit_data", function() {
                                var nama = $(this).data('nama');
                                var ket = $(this).data('ket');
                                var tgl = $(this).data('tgl');
                                var jml = $(this).data('jml');

                                // Isi form di dalam modal dengan data yang ada
                                $("#modal_edit #nama").val(nama);
                                $("#modal_edit #ket").val(ket);
                                $("#modal_edit #tgl").val(tgl);
                                $("#modal_edit #jml").val(jml);
                            });

                            function printTable() {
                                var printContents = document.getElementById('dataTables-example').outerHTML;
                                var originalContents = document.body.innerHTML;

                                var printWindow = window.open('', '', 'height=600,width=800');
                                printWindow.document.write('<html><head><title>Cetak Data Kas Keluar</title>');
                                printWindow.document.write(
                                    '<style>' +
                                    'table { width: 100%; border-collapse: collapse; } ' +
                                    'th, td { border: 1px solid black; padding: 8px; text-align: left; } ' +
                                    '</style>'
                                );
                                printWindow.document.write('</head><body>');
                                printWindow.document.write('<h2>Data Kas Keluar</h2>');
                                printWindow.document.write(printContents);
                                printWindow.document.write('</body></html>');
                                printWindow.document.close();
                                printWindow.print();
                            }
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php
        // Fungsi untuk hapus data
        if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
            $nama = $_GET['nama'];
            $sql = "DELETE FROM kas WHERE nama='$nama' AND jenis='keluar'";

            if ($koneksi->query($sql) === TRUE) {
                echo "<div class='alert alert-info'>Data Berhasil Dihapus</div>";
                echo "<meta http-equiv='refresh' content='1;url=?page=keluar'>";
            } else {
                echo "<div class='alert alert-danger'>Error: " . $koneksi->error . "</div>";
            }
        }
        ?>