<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="detail-card">
    <h2><?= $mahasiswa['nama']; ?></h2>
    <p><b>NIM:</b> <?= $mahasiswa['nim']; ?></p>
    <p><b>Prodi:</b> <?= $mahasiswa['prodi']; ?></p>
    <p><b>Email:</b> <?= $mahasiswa['email']; ?></p>

    <a href="index.php">← Kembali</a>
</div>

</body>
</html>