<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input Barang Baru</title>
    <style>
        body {
            font-family: Arial;
            background: #f7f7f7;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: 400px;
        }
        h2 { text-align: center; }
        input, select {
            width: 95%;
            padding: 8px;
            margin: 8px 0;
        }
        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover { background: #218838; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Input Barang Baru</h2>
        <form method="post" action="/barang/simpan">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" required>

            <label>Nama Barang</label>
            <input type="text" name="nama_barang" required>

            <label>Jenis</label>
            <input type="text" name="jenis" required>

            <label>Qty</label>
            <input type="number" name="qty" required>

            <label>Harga</label>
            <input type="number" name="harga" step="0.01" required>

            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>
