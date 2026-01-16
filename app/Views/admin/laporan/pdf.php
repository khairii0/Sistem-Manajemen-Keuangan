<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background: #eee;
        }

        h3 {
            text-align: center;
        }
    </style>
</head>

<body>

    <h3>Laporan Keuangan</h3>

    <?php
    $totalMasuk = 0;
    $totalKeluar = 0;
    ?>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis</th>
                <th>Periode</th>
                <th>Keterangan</th>
                <th>Total</th>
                <th>Dibuat Oleh</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($laporan as $row): ?>

                <?php
                if ($row['jenis_laporan'] == 'Masuk') {
                    $totalMasuk += $row['total_pemasukan'];
                } else {
                    $totalKeluar += $row['total_pengeluaran'];
                }
                ?>

                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($row['jenis_laporan']) ?></td>
                    <td><?= esc($row['periode']) ?></td>
                    <td>
                        <?= $row['jenis_laporan'] == 'Masuk'
                            ? esc($row['keterangan_masuk'] ?? '-')
                            : esc($row['keterangan_keluar'] ?? '-') ?>
                    </td>
                    <td>
                        <?= $row['jenis_laporan'] == 'Masuk'
                            ? 'Rp ' . number_format($row['total_pemasukan'], 0, ',', '.')
                            : 'Rp ' . number_format($row['total_pengeluaran'], 0, ',', '.') ?>
                    </td>
                    <td><?= esc($row['nama_user'] ?? 'System') ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal_dibuat'])) ?></td>
                </tr>
            <?php endforeach; ?>

            <!-- BARIS TOTAL -->
            <tr>
                <th colspan="4" style="text-align:right;">Total Pemasukan</th>
                <th colspan="3">
                    Rp <?= number_format($totalMasuk, 0, ',', '.') ?>
                </th>
            </tr>

            <tr>
                <th colspan="4" style="text-align:right;">Total Pengeluaran</th>
                <th colspan="3">
                    Rp <?= number_format($totalKeluar, 0, ',', '.') ?>
                </th>
            </tr>

            <tr>
                <th colspan="4" style="text-align:right;">Saldo Akhir</th>
                <th colspan="3">
                    Rp <?= number_format($totalMasuk - $totalKeluar, 0, ',', '.') ?>
                </th>
            </tr>

        </tbody>
    </table>

</body>

</html>