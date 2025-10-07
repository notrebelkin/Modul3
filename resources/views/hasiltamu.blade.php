<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tamu</title>
</head>
<body>
    <h2>Daftar Tamu</h2>
    
    <p><b>Nama:</b> {{ $nama ?? 'Tidak diisi' }}</p>
    <p><b>Umur:</b> {{ $umur ?? 'Tidak diisi' }}</p>
    <p><b>Alamat:</b> {{ $alamat ?? 'Tidak diisi' }}</p>
    <p><b>Lama Menginap:</b> {{ $lamapenginapan ?? 'Tidak diisi' }} hari</p>
    
    <br>
    
    <a href="/">Kembali</a>
</body>
</html>