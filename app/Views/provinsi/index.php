<?= $this->extend('layout_adminlte') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Provinsi</h3>
        <a href="/provinsi/create" class="btn btn-primary float-end">
            <i class="fa fa-plus"></i> Tambah
        </a>
    </div>

    <div class="card-body">

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Provinsi</th>
                    <th>Kota</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($provinsi as $p): ?>
                <tr>
                    <td><?= $p['id_prov'] ?></td>
                    <td><?= $p['nama_prov'] ?></td>
                    <td><?= $p['nama_kota'] ?></td>
                    <td>
                        <a href="/provinsi/edit/<?= $p['id_prov'] ?>" class="btn btn-warning btn-sm">
                            <i class="fa fa-edit"></i>
                        </a>

                        <a href="/provinsi/delete/<?= $p['id_prov'] ?>" 
                           onclick="return confirm('Yakin hapus data?')"
                           class="btn btn-danger btn-sm">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>

    </div>
</div>

<?= $this->endSection() ?>