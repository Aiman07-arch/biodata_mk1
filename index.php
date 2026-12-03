<!DOCTYPE html>
<html>
<head>
    <title>Borang Biodata Pelajar</title>
</head>
<body>

<h2>Borang Biodata Pelajar</h2>

<form action="proses.php" method="POST">

    Nama:
    <input type="text" name="nama" required>
    <br><br>

    No Matrik:
    <input type="text" name="matrik" required>
    <br><br>

    Kelas:
    <input type="text" name="kelas" required>
    <br><br>

    Umur:
    <input type="number" name="umur" required>
    <br><br>

    Jantina:
    <select name="jantina">
        <option value="Lelaki">Lelaki</option>
        <option value="Perempuan">Perempuan</option>
    </select>
    <br><br>

    <button type="submit">Hantar</button>

</form>

</body>
</html>
