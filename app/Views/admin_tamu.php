<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="shortcut icon" type="image/png" href="/assets/logo_milad.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2C4A3B; 
            --primary-dark: #1F362A;
            --accent: #E5C158; 
        }
        body { 
            background-color: var(--primary-dark); 
            color: white; 
            font-family: 'Montserrat', sans-serif;
            background-image: url('https://www.transparenttextures.com/patterns/stardust.png');
        }
        .card-elegant {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(229, 193, 88, 0.2);
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        .text-accent { color: var(--accent); font-family: 'Playfair Display', serif; }
        
        /* Style Tabel Custom agar Tembus Pandang */
        .table { color: rgba(255, 255, 255, 0.9) !important; margin-bottom: 0; }
        .table thead th { 
            border-bottom: 2px solid var(--accent); 
            color: var(--accent); 
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            background: transparent !important;
        }
        .table td { 
            border-bottom: 1px solid rgba(229, 193, 88, 0.1); 
            padding: 15px 10px;
            background: transparent !important;
            color: white !important;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(229, 193, 88, 0.05) !important;
        }

        /* Tombol-tombol Ciamik */
        .btn-gold { background-color: var(--accent); color: var(--primary-dark); font-weight: bold; border-radius: 30px; transition: 0.3s; }
        .btn-gold:hover { background-color: #fce883; transform: translateY(-2px); }
        
        .btn-outline-gold { 
            border: 1px solid var(--accent); 
            color: var(--accent); 
            border-radius: 30px; 
            background: transparent;
        }
        .btn-outline-gold:hover { 
            background: var(--accent); 
            color: var(--primary-dark); 
        }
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
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 50%;">Nama Komunitas</th>
                        <th style="width: 50%; text-align: center;">Opsi Pengiriman</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($semua_tamu as $t) : ?>
                        <?php $link = base_url($t['slug']); ?>
                        <tr>
                            <td class="align-middle fw-semibold"><?= esc($t['nama_komunitas']) ?></td>
                            <td class="align-middle">
                                <div class="d-flex justify-content-center gap-2">
                                    <button onclick="copyOnly('<?= $link ?>')" class="btn btn-sm btn-outline-gold" title="Salin Link Saja">
                                        <i class="bi bi-link-45deg"></i>
                                    </button>
                                    
                                    <button onclick="copyFull('<?= esc($t['nama_komunitas']) ?>', '<?= $link ?>')" class="btn btn-sm btn-gold px-3">
                                        <i class="bi bi-chat-left-quote me-1"></i> + Ucapan
                                    </button>

                                    <button onclick="sendWA('<?= esc($t['nama_komunitas']) ?>', '<?= $link ?>')" class="btn btn-sm btn-success rounded-pill px-3">
                                        <i class="bi bi-whatsapp me-1"></i> WA
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function getTemplate(nama, link) {
            return `Assalamu’alaikum Wr. Wb.

        Sugeng siang Sedulur PUSKOM PATI sedaya... 👋

        Tanpa mengurangi rasa hormat, menyambung tali silaturahmi antar sedulur, kami mengundang Bapak/Ibu/Saudara/i untuk hadir dalam acara:

        ✨ *MILAD PUSKOM PATI KE-12 & HALAL BIHALAL* ✨

        Biar makin gayeng, yuk kumpul bareng pada:

        🗓️ *Hari/Tanggal:* Minggu, 19 April 2026
        📍 *Tempat:* Perum Merpati Puri Jaya, Blok AC 6 No. 9, RT 05 RW 11, Desa Sukamantri, Kec. Pasar Kemis, Kab. Tangerang.

        Kehadiran dan doa restu para sedulur semua sangat berarti buat kami. Mohon konfirmasinya melalui link ini ya:
        🔗 ${link}

        Matur nuwun sanget atas perhatiannya. Sampai ketemu di lokasi, Lur!

        Wassalamu’alaikum Wr. Wb.`;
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