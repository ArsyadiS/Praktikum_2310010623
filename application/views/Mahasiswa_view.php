<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Data Mahasiswa oleh Arsyadi Syauqi dan 2310010623</title>
</head>
<body>

<h1>Selamat Datang di web Arsyadi Syauqi</h1>
<h2>Data Mahasiswa</h2>

<a href="<?php echo site_url('mahasiswa/tambah'); ?>">Tambah Data</a> |
<a href="<?php echo site_url('mahasiswa/cetak'); ?>">Cetak Data</a><br><br>

<table border="2" cellpadding="4" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($mahasiswa as $mhs) { ?>
        <tr>
            <td><?php echo $mhs->id_mahasiswa; ?></td>
            <td><?php echo $mhs->NIM; ?></td>
            <td><?php echo $mhs->nama_mhs; ?></td>
            <td><?php echo $mhs->nama_prodi; ?></td>
            <td>
                <a href="<?php echo site_url('mahasiswa/edit/'.$mhs->id_mahasiswa); ?>">Edit</a> |
                <a href="<?php echo site_url('mahasiswa/hapus/'.$mhs->id_mahasiswa); ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
