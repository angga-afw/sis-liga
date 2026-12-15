<?php
$kode = '';
$negara = '';
$champion = '';
$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = isset($_POST['kode_liga']) && is_string($_POST['kode_liga']) ? trim($_POST['kode_liga']) : '';
    $negara = isset($_POST['nama_negara']) && is_string($_POST['nama_negara']) ? trim($_POST['nama_negara']) : '';
    $champion = isset($_POST['champion']) && is_string($_POST['champion']) ? trim($_POST['champion']) : '';
    $jumlahChampion = filter_var($champion, FILTER_VALIDATE_INT);

    if ($kode === '' || $negara === '' || $jumlahChampion === false) {
        $pesanError = 'Isi kode liga, nama negara, dan champion dengan benar.';
    } else {
        try {
            require __DIR__ . '/koneksi.php';
            $pernyataan = $koneksi->prepare('INSERT INTO tb_liga (kode, negara, champion) VALUES (?, ?, ?)');
            $pernyataan->bind_param('ssi', $kode, $negara, $jumlahChampion);
            $pernyataan->execute();
            $pernyataan->close();
            $koneksi->close();

            header('Location: liga.php?berhasil=1');
            exit;
        } catch (mysqli_sql_exception $e) {
            error_log('Gagal menyimpan data liga: ' . $e->getMessage());
            http_response_code(500);
            $pesanError = 'Data gagal disimpan. Periksa koneksi dan tabel database.';
        }
    }
}

function escape($value)
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<html>
    <head>
        <title>Liga</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f2f2f2;
                margin: 0;
                padding: 20px;
            }
            h1 {
                color: #333;
            }
            nav {
                display: flex;
                gap: 10px;
                margin-bottom: 20px;
            }
            nav a {
                display: inline-block;
                text-decoration: none;
                color: #fff;
                background-color: #007BFF;
                padding: 10px 16px;
                border-radius: 4px;
            }
            nav a:hover,
            nav a.active {
                background-color: #0056b3;
            }
            label {
                display: block;
                margin-top: 10px;
            }
            input[type="text"], input[type="number"] {
                width: 200px;
                padding: 5px;
                margin-top: 5px;
            }
            input[type="submit"], input[type="reset"] {
                margin-top: 10px;
                padding: 5px 10px;
            }
        </style>
    </head>
    <body>
        <nav>
            <a href="index.php">Menu Utama</a>
            <a href="skor.php">Skor Liga</a>
            <a href="liga.php" class="active">Liga</a>
        </nav>
        <h1>Liga</h1>
        <p>Welcome to the Liga page!</p>
        <?php if ($pesanError !== ''): ?>
            <p role="alert"><?= escape($pesanError) ?></p>
        <?php elseif (isset($_GET['berhasil']) && $_GET['berhasil'] === '1'): ?>
            <p>Data liga berhasil disimpan.</p>
        <?php endif; ?>
        <form method="post" action="liga.php">
            <label for="kode_liga">Kode Liga:</label>
            <input type="text" id="kode_liga" name="kode_liga" value="<?= escape($kode) ?>" required /><br />
            <label for="nama_negara">Nama Negara:</label>
            <input type="text" id="nama_negara" name="nama_negara" value="<?= escape($negara) ?>" required /><br />
            <label for="champion">Champion:</label>
            <input type="number" id="champion" name="champion" value="<?= escape($champion) ?>" required /><br />
            <input type="submit" value="Submit" />
            <input type="reset" value="Reset" />
        </form>
    </body>
</html>