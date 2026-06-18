<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Data Log Hafalan</title>

    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f4f4f4;
        }
    </style>
</head>

<body>

    <h1>Daftar Log Hafalan</h1>
    <button><a href="/inputhandle/tambah">Tambah Log Hafalan</a></button>
    <?php if (!empty($records) && is_array($records)): ?>

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Santri</th>
                    <th>Tanggal</th>
                    <th>Surah</th>
                    <th>Jumlah Halaman</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>

                <?php $i = 1; ?>

                <?php foreach ($records as $row): ?>

                    <tr>
                        <td><?= $i++; ?></td>

                        <td><?= esc($row['nama'] ?? ''); ?></td>

                        <td><?= esc($row['Tanggal_Setor'] ?? ''); ?></td>

                        <td><?= esc($row['Surah'] ?? ''); ?></td>

                        <td><?= esc($row['Jumlah_Halaman'] ?? ''); ?></td>

                        <td><?= esc($row['Status'] ?? ''); ?></td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php else: ?>

        <p>Tidak ada data.</p>

    <?php endif; ?>

</body>

</html>