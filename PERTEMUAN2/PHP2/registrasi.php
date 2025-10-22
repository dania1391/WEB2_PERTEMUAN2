<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Registrasi</title>
</head>

<body>
    <?php
    $kembali = "<a href='formRegistrasi.php'>Kembali</a>";

    // Cek dulu apakah form dikirim lewat POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Gunakan operator null coalescing (??) agar tidak error
        $nama = $_POST['nama'] ?? '';
        $email = $_POST['email'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        $jenis_kelamin = $_POST['jenis_kelamin'] ?? '-';

        // Validasi input
        if ($nama == "" || $email == "" || $alamat == "") {
            if ($nama == "") {
                echo "Maaf, nama harus diisi<br>";
            }
            if ($email == "") {
                echo "Maaf, email harus diisi<br>";
            }
            if ($alamat == "") {
                echo "Maaf, alamat harus diisi<br>";
            }
            echo $kembali;
        } else {
            ?>
            <h2>Registrasi Berhasil</h2>
            <table border="1">
                <tr>
                    <td>Nama</td>
                    <td><?php echo htmlspecialchars($nama); ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><?php echo htmlspecialchars($email); ?></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td><?php echo htmlspecialchars($jenis_kelamin); ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><?php echo htmlspecialchars($alamat); ?></td>
                </tr>
                <tr>
                    <td></td>
                    <td><a href="formRegistrasi.php">Kembali</a></td>
                </tr>
            </table>
            <?php
        }
    } else {
        // Jika file diakses langsung tanpa POST
        echo "Silakan isi form terlebih dahulu.<br>";
        echo $kembali;
    }
    ?>
</body>

</html>
