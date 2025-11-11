<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Cetak Data Mahasiswa oleh Arsyadi Syauqi dan 2310010623</title>
</head>
<body onload="window.print()">

<h1>Selamat Datang di web Arsyadi Syauqi</h1>
<h2>Data Mahasiswa</h2>

<table border="2" cellpadding="4" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($mahasiswa as $mhs) { ?>
        <tr>
            <td><?php echo $mhs->id_mahasiswa; ?></td>
            <td><?php echo $mhs->NIM; ?></td>
            <td><?php echo $mhs->nama_mhs; ?></td>
            <td><?php echo $mhs->nama_prodi; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
