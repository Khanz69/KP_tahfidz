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


    <table>

        <tbody>

            <?php foreach ($hafalan as $row) : ?>

            <tr>

                <?php foreach ($row as $value) : ?>
                    <td><?= esc($value) ?></td>
                <?php endforeach; ?>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>



</body>
</html>