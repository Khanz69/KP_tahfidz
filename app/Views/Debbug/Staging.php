<!DOCTYPE html>
<html>
<head>
    <title>PreProcess Debug</title>
    <style>
        body {
            font-family: monospace;
            margin: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        th {
            background: #f5f5f5;
        }
    </style>
</head>
<body>

<h2>Data Hafalan</h2>

<?php if (empty($hafalan)) : ?>

    <p>Tidak ada data.</p>

<?php else : ?>

    <table>

        <thead>
            <tr>

                <?php foreach (array_keys($hafalan[0]) as $field) : ?>
                    <th><?= $field ?></th>
                <?php endforeach; ?>

            </tr>
        </thead>

        <tbody>

            <?php foreach ($hafalan as $row) : ?>

                <tr>

                    <?php foreach ($row as $value) : ?>
                        <td><?= $value ?></td>
                    <?php endforeach; ?>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>

</body>
</html>