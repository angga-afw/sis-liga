<html>
    <head>
        <title>Skor Liga</title>        
    </head>
    <body>
        <h1>Skor Liga</h1>
        <p>Welcome to the Skor Liga page!</p>
        <label>Skor Negara:</label>
        <select name="skor_negara">
            <option value="indonesia">Indonesia</option>
            <option value="malaysia">Malaysia</option>
            <option value="vietnam">Vietnam</option>
        </select>
        versus Negara
        <select name="versus_negara">
            <option value="jepang">Jepang</option>
            <option value="arab">Arab</option>
            <option value="thailand">Thailand</option>
        </select>
        <br />
        <label>Skor:</label>
        <input type="number" name="skor" />vs
        <input type="number" name="skor_versus" /><br />
        <input type="submit" value="Submit" />
    </body>
</html>