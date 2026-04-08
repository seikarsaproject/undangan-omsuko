<!DOCTYPE html>
<html>
<head>
    <title><?= esc($title) ?></title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .alert-success { color: green; font-weight: bold; margin-bottom: 15px;}
        .alert-error { color: red; font-weight: bold; margin-bottom: 15px;}
        .card { border: 1px solid #ccc; padding: 20px; width: 400px; border-radius: 8px;}
    </style>
</head>
<body>
    <h2>🛠️ Panel Admin: Import Undangan</h2>
    <div class="card">
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert-error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="/admin/proses-import" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?> 
            <p>Upload file <b>DATA UNDANGAN PAGUYUBAN.csv</b>:</p>
            <input type="file" name="file_csv" accept=".csv" required>
            <br><br>
            <button type="submit" style="padding: 10px 20px; cursor:pointer;">Mulai Import Data</button>
        </form>
    </div>
</body>
</html>