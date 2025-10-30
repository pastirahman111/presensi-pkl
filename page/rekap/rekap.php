<div class="row">
    <div class="col-md-12">
        <!-- Advanced Tables -->
        <div class="panel panel-primary">
            <div class="panel-heading">
                Data Rekapitulasi
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Keterangan</th>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Masuk</th>
                                <th>Keluar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $total = 0;
                            $total_keluar = 0;  
                            $saldo_akhir = 0;

                            // Query untuk menampilkan data
                            $sql = $koneksi->query("SELECT * FROM kas ");
                            while ($data = $sql->fetch_assoc()) {
                            ?>
                            <tr class="odd gradeX">
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['nama']; ?></td>
                                <td><?php echo $data['keterangan']; ?></td>
                                <td><?php echo date('d F Y', strtotime($data['tgl'])); ?></td>
                                <td><?php echo $data['jenis']; ?></td>
                                <td align="right"><?php echo number_format($data['jumlah']) . ",-"; ?></td>
                                <td align="right"><?php echo number_format($data['keluar']) . ",-"; ?></td>
                            </tr>
                            <?php
                                $total += $data['jumlah'];
                                $total_keluar += $data['keluar'];

                                $saldo_akhir = $total - $total_keluar;
                            }
                            ?>
                        </tbody>
                        <tr>
                            <th colspan="5" style="text-align: center; font-size: 20px;">Total Kas Masuk</th>
                            <th style="font-size: 19px; text-align: right;">
                                <?php echo number_format($total) . ",-"; ?>
                            </th>
                        </tr>
                        <tr>
                            <th colspan="5" style="text-align: center; font-size: 20px;">Total Kas Keluar</th>
                            <th style="font-size: 19px; text-align: right;">
                                <?php echo number_format($total_keluar) . ",-"; ?>
                            </th>
                        </tr>
                        <tr>
                            <th colspan="5" style="text-align: center; font-size: 20px;">Saldo Akhir</th>
                            <th style="font-size: 19px; text-align: right;">
                                <?php echo "Rp." . number_format($saldo_akhir) . ",-"; ?>
                            </th>
                        </tr>
                        <!-- Baris baru untuk tombol cetak -->
                        <tr>
                            <div class="panel-body">
                                <td colspan="7" align="1">
                                    <button class="btn btn-primary btn-lg" onclick="printTable()">Cetak Data</button>
                                </td>
                            </div>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Fungsi JavaScript untuk mencetak tabel -->
<script type="text/javascript">
function printTable() {
    var printContents = document.querySelector(".table-responsive").innerHTML;
    var originalContents = document.body.innerHTML;

    // Membuka window baru untuk mencetak
    var printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Cetak Data Rekapitulasi</title>');
    printWindow.document.write(
        '<style>table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid black; padding: 8px; text-align: left; } </style>'
    );
    printWindow.document.write('</head><body>');
    printWindow.document.write(printContents);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}
</script>