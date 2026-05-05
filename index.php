<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quis Web Programming</title>
</head>
<body>
<div class="padding-left: 16px">
    <h2>Quis Web Programming</h2>
    <form method="POST" action="" class="ab-4">
        <table border="1">
            <tr>
                <td>Nama </td>
                <td><input type="text" name="nama" placeholder="Masukkan Nama" required></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td><input type="number" name="nim" placeholder="Masukkan NIM" required></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><input type="text" name="kelas" placeholder="Masukkan Kelas" required></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>
                    <input type="radio" name="jenis_kelamin" value="laki-laki" required> Laki-laki
                    <input type="radio" name="jenis_kelamin" value="perempuan" required> Perempuan
</td>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="kirim">Submit</button>
                </td>
            </tr>
        </table>
        <?php if (isset($_POST['kirim'])): ?>
            <div style= "margin-top: 20px;">
                <p><strong>Nama:</strong> <?php echo htmlspecialchars($_POST['nama']); ?></p>
                <p><strong>NIM:</strong> <?php echo htmlspecialchars($_POST['nim']); ?></p>
                <p><strong>Kelas:</strong> <?php echo htmlspecialchars($_POST['kelas']); ?></p>
                <p><strong>Jenis Kelamin:</strong> <?php echo htmlspecialchars($_POST['jenis_kelamin']); ?></p>
        </div>
        <?php endif; ?>
        </div>
    </form>
</body>
</html>