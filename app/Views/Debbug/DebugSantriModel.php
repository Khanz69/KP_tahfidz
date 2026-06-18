<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Phase</title>
</head>
<body>
    <h1>Debug Phase</h1>

    <br>
    <h2>Data dari Model</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Gender</th>
                <th>Kelas</th>
                <th>Kamar</th>
                <th>Progress</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($santri)): ?>
                <?php foreach ($santri as $s): ?>
                    <tr>
                        <td><?= $s['Id'] ?></td>
                        <td><?= $s['Nama'] ?></td>
                        <td><?= $s['Gender'] ?></td>
                        <td><?= $s['Kelas'] ?></td>
                        <td><?= $s['Kamar'] ?></td>
                        <td><?= $s['Progress'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Data tidak ada</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>