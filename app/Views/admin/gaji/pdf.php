<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Gaji</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        .text-right {
            text-align: right;
        }

        .status-lunas {
            color: green;
            font-weight: bold;
        }

        .status-belum {
            color: orange;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h3 style="text-align:center;">Laporan Gaji Pegawai</h3>
    <table>
        <thead>
            <tr>
                <th>NO</th>
                <th>NIP</th>
                <th>NAMA PEGAWAI</th>
                <th>BULAN / TAHUN</th>
                <th>TOTAL GAJI</th>
                <th>STATUS</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($gaji as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nip'] ?? '-' ?></td>
                    <td><?= $row['nama_pegawai'] ?? '-' ?></td>
                    <td><?= $row['bulan'] ?> / <?= $row['tahun'] ?></td>
                    <td class="text-right">Rp <?= number_format($row['total_gaji'], 0, ',', '.') ?></td>
                    <td class="<?= $row['status_pembayaran'] == 'Lunas' ? 'status-lunas' : 'status-belum' ?>">
                        <?= $row['status_pembayaran'] ?>
                    </td>
                </tr>

            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>