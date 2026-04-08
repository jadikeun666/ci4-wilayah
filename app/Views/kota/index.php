<!DOCTYPE html>
<html>
<head>
    <title>Data Kota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h3 class="mb-3">Data Kota</h3>

    <a href="/kota/create" class="btn btn-primary mb-3">Tambah Kota</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Kota</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kota as $k): ?>
            <tr>
                <td><?= $k['id_kota'] ?></td>
                <td><?= $k['nama_kota'] ?></td>
                <td>
                    <a href="/kota/edit/<?= $k['id_kota'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/kota/delete/<?= $k['id_kota'] ?>" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>

</body>
</html>
