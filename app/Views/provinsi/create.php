<!DOCTYPE html>
<html>
<head>
    <title>Tambah Provinsi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h3 class="mb-3">Tambah Provinsi</h3>

    <div class="card">
        <div class="card-body">

            <form action="/provinsi/store" method="post">

                <div class="mb-3">
                    <label class="form-label">Kota</label>
                    <select name="id_kota" class="form-select" required>
                        <?php foreach ($kota as $k): ?>
                        <option value="<?= $k['id_kota'] ?>">
                            <?= $k['nama_kota'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Provinsi</label>
                    <input type="text" name="nama_prov" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="/provinsi" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
