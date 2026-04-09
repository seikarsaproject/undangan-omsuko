<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container bg-white p-4 rounded shadow-sm">
        <h3 class="mb-4 text-center">Daftar Link Undangan Klien</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Komunitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($semua_tamu as $t) : ?>
                    <?php $link = base_url($t['slug']); ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($t['nama_komunitas']) ?></td>
                        <td>
                            <span class="badge bg-<?= $t['status'] == 'aktif' ? 'success' : 'danger' ?>">
                                <?= esc($t['status']) ?>
                            </span>
                        </td>
                        <td>
                            <button onclick="navigator.clipboard.writeText('<?= $link ?>'); alert('Link <?= esc($t['nama_komunitas']) ?> berhasil dicopy!');" class="btn btn-sm btn-secondary">
                                Copy Link
                            </button>
                            <a href="https://wa.me/?text=Kepada%20Yth.%20<?= urlencode($t['nama_komunitas']) ?>%0A%0ABerikut%20adalah%20link%20undangan%20Anda%3A%0A<?= urlencode($link) ?>" target="_blank" class="btn btn-sm btn-success">
                                Kirim WA
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>