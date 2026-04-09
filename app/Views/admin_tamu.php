<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2C4A3B; 
            --primary-dark: #1F362A;
            --accent: #E5C158; 
        }
        body { background-color: var(--primary-dark); color: white; font-family: 'Montserrat', sans-serif; }
        .card-elegant {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(229, 193, 88, 0.3);
            border-radius: 20px;
        }
        .text-accent { color: var(--accent); font-family: 'Playfair Display', serif; }
        .btn-gold { background-color: var(--accent); color: var(--primary-dark); font-weight: bold; border-radius: 30px; }
        .btn-gold:hover { background-color: #fce883; }
        .table { color: white; }
    </style>
</head>
<body class="p-4">
    <div class="container">
        <h2 class="text-center text-accent mb-4">Dashboard Manajemen Undangan</h2>

        <div class="card-elegant p-4 mb-5">
            <h5 class="text-accent mb-3"><i class="bi bi-person-plus-fill me-2"></i>Buat Undangan Baru</h5>
            <form action="/undangan/tambah-tamu" method="post" class="row g-3">
                <?= csrf_field() ?>
                <div class="col-md-9">
                    <input type="text" name="nama_komunitas" class="form-control bg-dark text-white border-secondary" placeholder="Masukkan Nama Komunitas / Tamu..." required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-gold w-100">Buat Link</button>
                </div>
            </form>
        </div>

        <div class="card-elegant p-4">
            <h5 class="text-accent mb-4"><i class="bi bi-card-list me-2"></i>Daftar Link Undangan</h5>
            <div class="table-responsive">
                <table class="table table-hover border-secondary">
                    <thead>
                        <tr>
                            <th>Nama Komunitas</th>
                            <th>Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($semua_tamu as $t) : ?>
                            <?php $link = base_url($t['slug']); ?>
                            <tr>
                                <td class="align-middle"><?= esc($t['nama_komunitas']) ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button onclick="copyOnly('<?= $link ?>')" class="btn btn-sm btn-outline-light">
                                            <i class="bi bi-link-45deg"></i> Link
                                        </button>
                                        
                                        <button onclick="copyFull('<?= esc($t['nama_komunitas']) ?>', '<?= $link ?>')" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-chat-quote"></i> Link + Ucapan
                                        </button>

                                        <button onclick="sendWA('<?= esc($t['nama_komunitas']) ?>', '<?= $link ?>')" class="btn btn-sm btn-success">
                                            <i class="bi bi-whatsapp"></i> WA
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function getTemplate(nama, link) {
            return `Assalamu'alaikum Wr. Wb.\n\nKepada Yth.\n*${nama}*\n\nTanpa mengurangi rasa hormat, kami mengundang Bapak/Ibu/Saudara/i untuk hadir di acara:\n*MILAD PUSKOM PATI KE-12 & HALAL BIHALAL*\n\nMohon doa restu dan kehadirannya melalui link berikut:\n${link}\n\nTerima kasih.\nWassalamu'alaikum Wr. Wb.`;
        }

        function copyOnly(link) {
            navigator.clipboard.writeText(link);
            alert("Link saja berhasil disalin!");
        }

        function copyFull(nama, link) {
            const text = getTemplate(nama, link);
            navigator.clipboard.writeText(text);
            alert("Link & Ucapan Aesthetic berhasil disalin!");
        }

        function sendWA(nama, link) {
            const text = encodeURIComponent(getTemplate(nama, link));
            window.open(`https://wa.me/?text=${text}`, '_blank');
        }
    </script>
</body>
</html>