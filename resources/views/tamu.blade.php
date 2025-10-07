<!DOCTYPE html>
<html>
<head>
    <title>Form Tamu</title>
</head>
<body>
    <h2>Identitas Tamu</h2>
    <form action="/hasiltamu" method="post">
        @csrf
        <label>Nama:</label>
        <input type="text" name="nama"><br><br>

        <label>Umur:</label>
        <input type="number" name="umur"><br><br>

        <label>alamat:</label>
        <textarea name="alamat"></textarea><br><br>

        <label>Lama Menginap (hari)</label>
        <input type="number" name="lamapenginapan"><br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>