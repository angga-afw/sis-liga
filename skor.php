<html>
    <head>
        <title>Skor Liga</title>  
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
            input[type="number"], select {
                width: 200px;
                padding: 5px;
                margin-top: 5px;
            }
            input[type="submit"] {
                margin-top: 10px;
                padding: 5px 10px;
            }
        </style>      
    </head>
    <body>
        <nav>
            <a href="index.php">Menu Utama</a>
            <a href="skor.php" class="active">Skor Liga</a>
            <a href="liga.php">Liga</a>
        </nav>
        <h1>Skor Liga</h1>
        <p>Welcome to the Skor Liga page!</p>
        <label>Skor Negara:</label>
        <select name="skor_negara">
            <option value="indonesia">Indonesia</option>
            <option value="malaysia">Malaysia</option>
            <option value="vietnam">Vietnam</option>
        </select>
        versus Negara:
        <select name="versus_negara">
            <option value="jepang">Jepang</option>
            <option value="arab">Arab</option>
            <option value="thailand">Thailand</option>
        </select>
        <br />
        <label>Skor:</label>
        <input type="number" name="skor" /> VS
        <input type="number" name="skor_versus" /><br />
        <input type="submit" value="Submit" />
    </body>
</html>