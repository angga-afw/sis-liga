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
        <h1>Liga</h1>
        <p>Welcome to the Liga page!</p>
        <label>Kode Liga:</label>
        <input type="text" name="kode_liga" /><br />
        <label>Nama Negara:</label>
        <input type="text" name="nama_negara" /><br />
        <label>Champion:</label>
        <input type="number" name="champion" /><br />
        <input type="submit" value="Submit" />
        <input type="reset" value="Reset" />
    </body>
</html>