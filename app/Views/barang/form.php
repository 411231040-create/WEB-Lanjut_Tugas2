<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Input Barang Baru</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-sm p-4">
    <h3 class="text-center fw-bold mb-4">Form Input Barang Baru</h3>

    <!-- Form Input -->
    <form action="<?= base_url('barang/simpan') ?>" method="post">
      <div class="mb-3">
        <label for="kode_barang" class="form-label">Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required>
      </div>

      <div class="mb-3">
        <label for="nama_barang" class="form-label">Nama Barang</label>
        <input type="text" class="form-control" name="nama_barang" required>
      </div>

      <div class="mb-3">
        <label for="jenis" class="form-label">Jenis</label>
        <input type="text" class="form-control" name="jenis" required>
      </div>

      <div class="mb-3">
        <label for="qty" class="form-label">Qty</label>
        <input type="number" class="form-control" name="qty" required>
      </div>

      <div class="mb-3">
        <label for="harga" class="form-label">Harga</label>
        <input type="number" step="0.01" class="form-control" name="harga" required>
      </div>

      <button type="submit" class="btn btn-success">Simpan</button>
    </form>
  </div>

  <!-- Tabel Data Barang -->
  <div class="card shadow-sm mt-5 p-4">
    <h4 class="fw-bold mb-3">Daftar Barang</h4>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Kode Barang</th>
          <th>Nama Barang</th>
          <th>Jenis</th>
          <th>Qty</th>
          <th>Harga</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($barang)): ?>
          <?php $no = 1; foreach ($barang as $b): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($b['kode_barang']) ?></td>
            <td><?= esc($b['nama_barang']) ?></td>
            <td><?= esc($b['jenis']) ?></td>
            <td><?= esc($b['qty']) ?></td>
            <td>Rp <?= number_format($b['harga'], 2, ',', '.') ?></td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center">Belum ada data barang</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
