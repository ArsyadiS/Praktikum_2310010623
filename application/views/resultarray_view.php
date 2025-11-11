<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Mahasiswa oleh Arsyadi Syauqi dan 2310010623</title>
</head>
<body>

<h1>Selamat Datang di web Arsyadi Syauqi Metode Result_array</h1>
<table border="2">
    <thead>
        <tr>
            <th>NO</th>
            <th>NIM</th>
            <th>Nama</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1;
    foreach ($result_array as $row) { ?>
        <tr>
            <td><?php echo $no++ ?></td>
            <td><?php echo $row['NIM'] ?></td>
            <td><?php echo $row['nama_mhs'] ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>

</body>
</html>
