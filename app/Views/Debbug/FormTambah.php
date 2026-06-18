<!DOCTYPE html>
<html>

<head>
    <title>Input Log Hafalan</title>
</head>

<body>

    <h1>Form Input Hafalan</h1>

    <form action="/inputhandle/input" method="post">

        <?= csrf_field() ?>

        <p>
            <label>Surah</label><br>
            <input type="text" name="Surah" required>
        </p>

        <p>
            <label>Penguji</label><br>

            <select name="Penguji" required>

                <option value="">
                    -- Pilih Penguji --
                </option>

                <?php if (!empty($users)) : ?>

                    <?php foreach ($users as $u) : ?>

                        <option value="<?= esc($u['Id']) ?>">

                            <?= esc($u['Username']) ?>

                        </option>

                    <?php endforeach; ?>

                <?php endif; ?>

            </select>
        </p>

        <p>
            <label>Jumlah Halaman</label><br>
            <input type="number" name="Jumlah_Halaman" required>
        </p>

        <p>
            <label>Status</label><br>

            <select name="Status" required>
                <option value="">
                    -- Pilih Status --
                </option>

                <option value="Lulus">
                    Lulus
                </option>

                <option value="Tidak Lulus">
                    Tidak Lulus
                </option>
            </select>
        </p>

        <p>
            <label>Santri</label><br>

            <select name="Id_Santri" required>

                <option value="">
                    -- Pilih Santri --
                </option>

                <?php if (!empty($santri)) : ?>

                    <?php foreach ($santri as $s) : ?>

                        <option value="<?= esc($s['Id']) ?>">

                            <?= esc($s['Nama']) ?>

                        </option>

                    <?php endforeach; ?>

                <?php endif; ?>

            </select>
        </p>

        <button type="submit">
            Simpan Data
        </button>

    </form>

</body>

</html>