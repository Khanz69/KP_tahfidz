<!DOCTYPE html>
<html>

<head>
    <title>Data Surah</title>
</head>

<body>

    <h1>Daftar Surah</h1>

    <table border="1" cellpadding="10">

        <tr>
            <th>No Surah</th>
            <th>Nama Surah</th>
        </tr>

        <?php foreach ($surah as $s): ?>

            <tr>
                <td><?= esc($s['No_Surah']); ?></td>
                <td><?= esc($s['Nama_Surah']); ?></td>
            </tr>

        <?php endforeach; ?>

    </table>

</body>

</html>