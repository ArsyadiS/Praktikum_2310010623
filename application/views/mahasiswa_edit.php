<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Data Mahasiswa oleh Arsyadi Syauqi dan 2310010623</title>
</head>
<body>

<h1>Selamat Datang di web Arsyadi Syauqi</h1>
<h2>Edit Data Mahasiswa</h2>

<form action="<?php echo site_url('mahasiswa/update'); ?>" method="post">
    <input type="hidden" name="id_mahasiswa" value="<?php echo $mahasiswa->id_mahasiswa; ?>">
    <table>
        <tr>
            <td>NIM</td>
            <td><input type="text" name="NIM" value="<?php echo $mahasiswa->NIM; ?>" required></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><input type="text" name="nama_mhs" value="<?php echo $mahasiswa->nama_mhs; ?>" required></td>
        </tr>
        <tr>
            <td>Program Studi</td>
            <td>
                <select name="id_prodi" required>
                    <?php foreach ($prodi as $p) { ?>
                        <option value="<?php echo $p->id_prodi; ?>"
                            <?php if ($p->id_prodi == $mahasiswa->id_prodi) echo "selected"; ?>>
                            <?php echo $p->nama_prodi; ?>
                        </option>
                    <?php } ?>
                </select>
            </td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Update"></td>
        </tr>
    </table>
</form>

</body>
</html>
