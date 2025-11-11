<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tambah Data Mahasiswa oleh Arsyadi Syauqi dan 2310010623</title>
</head>
<body>

<h1>Selamat Datang di web Arsyadi Syauqi</h1>
<h2>Tambah Data Mahasiswa</h2>

<form action="<?php echo site_url('mahasiswa/tambah_aksi'); ?>" method="post">
    <table>
        <tr>
            <td>NIM</td>
            <td><input type="text" name="NIM" required></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><input type="text" name="nama_mhs" required></td>
        </tr>
        <tr>
            <td>Program Studi</td>
            <td>
                <select name="id_prodi" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <?php foreach ($prodi as $p) { ?>
                        <option value="<?php echo $p->id_prodi; ?>"><?php echo $p->nama_prodi; ?></option>
                    <?php } ?>
                </select>
            </td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Simpan"></td>
        </tr>
    </table>
</form>

</body>
</html>
