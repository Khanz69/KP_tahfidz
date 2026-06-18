<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        table,
        th,
        td {
            border: 1px solid #333;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
        }

        .edit {
            background-color: orange;
            color: white;
        }

        .hapus {
            background-color: red;
            color: white;
        }

        .tambah {
            background-color: green;
            color: white;
            display: inline-block;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <h1>Data User</h1>

    <a href="/user/tambah" class="btn tambah">+ Tambah User</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($user)) : ?>
                <?php foreach ($user as $u) : ?>

                    <tr>
                        <td><?= $u['Id']; ?></td>
                        <td><?= $u['Username']; ?></td>
                        <td><?= $u['Email']; ?></td>
                        <td><?= $u['role']; ?></td>

                        <td>
                            <a href="/user/edit/<?= $u['Id']; ?>" class="btn edit">
                                Edit
                            </a>

                            <a href="/user/hapus/<?= $u['Id']; ?>" class="btn hapus">
                                Hapus
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else : ?>

                <tr>
                    <td colspan="5">
                        Data user kosong
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

</body>

</html>