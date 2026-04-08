<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h3 class="mb-3">Tambah Kota</h3>

    <div class="card">
        <div class="card-body">

            <form action="/kota/store" method="post">
                <div class="mb-3">
                    <label class="form-label">Nama Kota</label>
                    <input type="text" name="nama_kota" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="/kota" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>

</div>

</body>
</html>
