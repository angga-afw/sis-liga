<html>
<head>
    <title>Menu Liga</title>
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
    </style>
</head>
<body>
    <h1>Halaman Liga</h1>
    <nav>
        <a href="index.php" class="active">Menu Utama</a>
        <a href="skor.php">Skor Liga</a>
        <a href="liga.php">Liga</a>
    </nav>
</body>
</html>