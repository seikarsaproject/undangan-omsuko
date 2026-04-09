<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only"> 
    <title><?= esc($title) ?></title>
    
    
    <link rel="shortcut icon" type="image/png" href="/assets/logo_milad.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2C4A3B; 
            --primary-dark: #1F362A;
            --accent: #E5C158; 
            --bg-light: #F4FDF4; 
        }
        
        body {
            background-color: var(--primary-dark);
            color: #333;
            font-family: 'Montserrat', sans-serif;
        }

        body.lock-scroll {
            overflow: hidden;
        }

        .font-serif { font-family: 'Playfair Display', serif; }
        .font-signature { font-family: 'Great Vibes', cursive; color: var(--accent); font-size: 2.5rem; }
        .text-accent { color: var(--accent); }
        
        /* --- ANIMASI CUSTOM --- */
        @keyframes pulse-btn {
            0% { box-shadow: 0 0 0 0 rgba(229, 193, 88, 0.7); }
            70% { box-shadow: 0 0 0 15px rgba(229, 193, 88, 0); }
            100% { box-shadow: 0 0 0 0 rgba(229, 193, 88, 0); }
        }

        @keyframes float-card {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        @keyframes spinner-border {
            to { transform: rotate(360deg); }
        }

        .floating-element { animation: float-card 4s ease-in-out infinite; }
        .text-shadow-elegant { text-shadow: 2px 2px 8px rgba(0,0,0,0.9); }

        /* --- SECTION 0: SPLASH SCREEN (BLACK & CINEMATIC) --- */
        #splash-screen {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100vh;
            background-color: #000000; 
            z-index: 10000; 
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 1s ease-out, visibility 1s ease-out;
        }
        
        #splash-screen.fade-out {
            opacity: 0;
            visibility: hidden;
        }

        .splash-logo {
            max-width: 280px;
            width: 85%;
            height: auto;
            border-radius: 0; 
            box-shadow: none; 
            animation: float-card 4s ease-in-out infinite;
        }
        
        .loading-spinner {
            width: 2.5rem;
            height: 2.5rem;
            border: 0.25em solid rgba(229, 193, 88, 0.2);
            border-right-color: var(--accent);
            border-radius: 50%;
            display: inline-block;
            animation: spinner-border .75s linear infinite;
        }
        
        /* --- SECTION 1: COVER MONUMEN PATI --- */
        #cover {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100vh;
            /* GAMBAR LANDSCAPE UNTUK LAPTOP/PC */
            background-image: url('/assets/pati_monumen.png'); 
            background-size: cover;
            background-position: center;
            z-index: 9999; 
            display: flex;
            flex-direction: column;
            justify-content: flex-end; 
            padding-bottom: 5vh; 
            align-items: center;
            text-align: center;
            color: white;
            transition: opacity 1.5s ease-out;
            opacity: 0; 
        }
        
        #cover::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.6) 60%, rgba(0,0,0,0.9) 100%); 
            z-index: 1;
        }
        
        #cover .container { position: relative; z-index: 2; }

        .glass-panel {
            background: rgba(31, 54, 42, 0.3); 
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 30px 20px;
            border-radius: 25px;
            border: 1px solid rgba(229, 193, 88, 0.4); 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            max-width: 500px;
            width: 90%;
            margin: 0 auto;
        }
        
        .btn-gold {
            background-color: var(--accent);
            color: var(--primary-dark);
            border: none;
            border-radius: 30px;
            padding: 12px 35px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: 0.3s;
            animation: pulse-btn 2s infinite; 
        }
        
        .btn-gold:hover {
            background-color: #fce883;
            color: var(--primary-dark);
            transform: translateY(-3px);
            animation: none; 
        }

        /* --- SECTION 2+: KONTEN UTAMA --- */
        #main-content {
            background-image: url('https://www.transparenttextures.com/patterns/stardust.png');
            background-color: var(--primary);
            color: white;
            display: none; 
        }

        .card-elegant {
            background: linear-gradient(145deg, rgba(255,255,255,0.05) 0%, rgba(0,0,0,0.2) 100%);
            border: 1px solid rgba(229, 193, 88, 0.3);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            position: relative;
            backdrop-filter: blur(8px);
        }

        .card-elegant::before {
            content: '';
            position: absolute;
            top: 10px; left: 10px; right: 10px; bottom: 10px;
            border: 1px solid rgba(229, 193, 88, 0.15);
            border-radius: 12px;
            pointer-events: none;
        }

        .divider-custom {
            display: flex; align-items: center; justify-content: center; margin: 20px 0; opacity: 0.7;
        }
        .divider-custom::before, .divider-custom::after {
            content: ''; flex: 1; border-bottom: 1px solid var(--accent); max-width: 80px;
        }
        .divider-custom span { color: var(--accent); padding: 0 15px; font-size: 1.2rem; }

        .countdown-box {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--accent); border-radius: 10px;
            padding: 15px 20px; min-width: 90px; color: var(--accent);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2); backdrop-filter: blur(5px);
        }

        .logo-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 15px; justify-items: center; align-items: center; margin-top: 30px;
        }
        
        .logo-item {
            width: 100px; height: 100px; background-color: white; 
            border-radius: 10px; padding: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            display: flex; justify-content: center; align-items: center; transition: transform 0.3s ease;
        }
        .logo-item:hover { transform: scale(1.1); }
        .logo-item img { max-width: 100%; max-height: 100%; object-fit: contain; }

        /* --- UI BUKU TAMU REFINED --- */
        #daftar-ucapan {
            max-height: 500px;
            overflow-y: auto;
            padding-right: 15px;
            scrollbar-width: thin;
            scrollbar-color: var(--accent) transparent;
        }

        #daftar-ucapan::-webkit-scrollbar { width: 6px; }
        #daftar-ucapan::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 10px; }

        .guest-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(229, 193, 88, 0.2);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }

        .guest-card:hover {
            transform: translateX(5px);
            background: rgba(255, 255, 255, 0.07);
            border-color: var(--accent);
        }

        .guest-avatar {
            width: 45px;
            height: 45px;
            background: var(--accent);
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 0 15px rgba(229, 193, 88, 0.3);
        }

        .guest-info strong {
            color: var(--accent);
            font-size: 1.05rem;
            display: block;
        }

        .guest-info small {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* =======================================================
           RESPONSIVE MOBILE KHUSUS UNTUK HP
           ======================================================= */
        @media (max-width: 768px) {
            #cover {
                /* GANTI GAMBAR JADI VERSI PORTRAIT KHUSUS DI HP DAN UDAH PNG */
                background-image: url('/assets/pati_monumen_mobile.png'); 
                background-position: center bottom; 
                padding-bottom: 40px; /* Jarak pas buat di area paving block */
            }
            
            /* Kurangin efek overlay gelap di HP biar gambar langitnya tetep cerah */
            #cover::before {
                background: linear-gradient(to bottom, rgba(0,0,0,0.0) 0%, rgba(0,0,0,0.4) 60%, rgba(0,0,0,0.8) 100%); 
            }

            .glass-panel {
                padding: 25px 20px; 
                width: 92%; 
            }

            .glass-panel h5 { font-size: 0.8rem !important; margin-bottom: 5px !important; }
            .glass-panel h1 { font-size: 1.8rem !important; margin-bottom: 10px !important; }
            .glass-panel hr { margin-bottom: 15px !important; }
            .glass-panel p { font-size: 0.8rem !important; margin-bottom: 15px !important; }
            .glass-panel h2 { font-size: 1.4rem !important; margin-bottom: 15px !important; }
            
            .btn-gold { padding: 10px 25px; font-size: 0.95rem; }
        }
    </style>
</head>
<body class="lock-scroll">

    <audio id="bg-music" loop>
        <source src="/assets/backsound.mp3" type="audio/mpeg">
    </audio>

    <section id="splash-screen">
        <div class="splash-content text-center">
            <img src="/assets/logo_milad.png" alt="Logo Milad 12" class="splash-logo mb-4">
            <div class="d-block mb-3">
                <div class="loading-spinner" role="status"></div>
            </div>
            <p class="font-serif text-accent text-shadow-elegant" style="letter-spacing: 3px; font-size: 0.85rem;">MEMUAT UNDANGAN...</p>
        </div>
    </section>

    <section id="cover">
        <div class="container">
            <div class="glass-panel">
                <h5 class="mb-2 font-serif text-shadow-elegant" style="color: var(--accent); letter-spacing: 3px; font-size: 0.9rem;">UNDANGAN EKSKLUSIF</h5>
                <h1 class="display-6 fw-bold mb-3 font-serif text-shadow-elegant" style="line-height: 1.2;">Milad Ke-12<br>PUSKOM PATI</h1>
                
                <hr style="border-color: var(--accent); opacity: 0.5; width: 50%; margin: 0 auto 15px auto;">
                
                <p class="mb-1" style="font-size: 0.85rem; opacity: 0.9;">Kepada Yth. Bapak/Ibu/Saudara/i dari:</p>
                <h2 class="fw-bold mb-3 px-3 text-shadow-elegant" style="color: var(--accent); font-size: 1.5rem;"><?= esc($tamu['nama_komunitas']) ?></h2>
                
                <button onclick="bukaUndangan()" class="btn btn-gold mt-2">
                    <i class="bi bi-envelope-open-heart me-2"></i> Buka Undangan
                </button>
            </div>
        </div>
    </section>

    <main id="main-content">
        
        <section class="min-vh-100 d-flex flex-column justify-content-center align-items-center text-center p-4">
            <div class="container" data-aos="fade-up" data-aos-duration="1200">
                <div class="row justify-content-center">
                    <div class="col-lg-9 col-xl-8">
                        <div class="card-elegant floating-element">
                            <h3 class="font-serif mb-3" style="color: var(--accent);">Assalamu'alaikum Wr. Wb.</h3>
                            <div class="divider-custom"><span>♦</span></div>
                            
                            <p class="mx-auto mt-4 mb-4" style="line-height: 1.9; font-size: 1.05rem; opacity: 0.9;">
                                Segala puji syukur atas kehadirat Allah SWT.<br>
                                Semoga kita selalu diberikan Rahmat dan Hidayah dalam menjalankan segala aktifitas. Aamiin.<br><br>
                                Mengharap dengan hormat atas kehadiran Bapak/Ibu/saudara/i, dalam kegiatan :
                            </p>
                            
                            <h2 class="font-serif fw-bold my-4" style="color: var(--accent); letter-spacing: 1px;">MILAD PUSKOM PATI KE -12 & HALAL BIHALAL</h2>
                            <p class="mb-0 opacity-75">yang InsyaAllah akan dilaksanakan pada :</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container text-center">
                <div data-aos="zoom-in" data-aos-duration="1000">
                    <div class="row justify-content-center mb-5">
                        <div class="col-lg-9 col-xl-8">
                            <div class="card-elegant text-white">
                                <div class="row">
                                    <div class="col-md-5 mb-4 mb-md-0 border-md-end border-warning" style="border-opacity: 0.3;">
                                        <i class="bi bi-calendar-event fs-1 mb-3 d-block" style="color: var(--accent);"></i>
                                        <h5 class="fw-bold" style="color: var(--accent); letter-spacing: 1px;">HARI / TANGGAL</h5>
                                        <h3 class="font-serif mt-3 mb-1">Minggu</h3>
                                        <p class="fs-5 mb-0">19 April 2026</p>
                                        <p class="mt-2 opacity-75" style="font-size: 0.9rem;">Pukul 09.00 WIB - Selesai</p>
                                    </div>
                                    <hr class="d-md-none" style="border-color: var(--accent); opacity: 0.3;">
                                    <div class="col-md-7 mt-4 mt-md-0">
                                        <i class="bi bi-geo-alt fs-1 mb-3 d-block" style="color: var(--accent);"></i>
                                        <h5 class="fw-bold" style="color: var(--accent); letter-spacing: 1px;">TEMPAT</h5>
                                        <h4 class="font-serif mt-3">Perum Merpati Puri Jaya</h4>
                                        <p class="mb-4 opacity-75" style="font-size: 0.9rem; line-height: 1.6;">Jl. Merpati Modena 1 No.4 Blok AC3,<br>Sukamantri, Kec. Pasar Kemis,<br>Kab. Tangerang, Banten 15560</p>
                                        <a href="https://maps.app.goo.gl/V4MPB171BtLEmYCr9" target="_blank" class="btn btn-outline-light rounded-pill px-4" style="border-color: var(--accent); color: var(--accent);">
                                            <i class="bi bi-map me-2"></i> Lihat Google Maps
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="divider-custom mt-5 mb-4" data-aos="fade-up"><span style="font-size: 1rem;">Menuju Acara</span></div>
                    <div class="d-flex justify-content-center gap-2 gap-md-3 flex-wrap" id="countdown-wrapper" data-aos="fade-up" data-aos-delay="200">
                        <div class="countdown-box"><h2 id="hari" class="mb-0 fw-bold">00</h2><small>Hari</small></div>
                        <div class="countdown-box"><h2 id="jam" class="mb-0 fw-bold">00</h2><small>Jam</small></div>
                        <div class="countdown-box"><h2 id="menit" class="mb-0 fw-bold">00</h2><small>Menit</small></div>
                        <div class="countdown-box"><h2 id="detik" class="mb-0 fw-bold">00</h2><small>Detik</small></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5 mt-5" style="background-color: var(--bg-light); color: var(--primary);">
            <div class="container text-center" data-aos="fade-up" data-aos-duration="1000">
                <h2 class="font-serif fw-bold mb-3" style="color: var(--primary-dark);">Turut Mengundang</h2>
                <div class="divider-custom" style="opacity: 0.3;"><span>♦</span></div>
                <p class="mb-4" style="color: #555; font-size: 0.95rem;">
                    Dengan segala kerendahan hati, <br>
                    kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara bersama:
                </p>

                <div class="logo-grid">
                    <?php
                    $logoPath = FCPATH . 'assets/logo_paguyuban/';
                    if (is_dir($logoPath)) {
                        $logos = glob($logoPath . '*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE);
                        $delay = 100;
                        
                        foreach ($logos as $logo) {
                            $fileName = basename($logo);
                            ?>
                            <div class="logo-item" data-aos="zoom-in" data-aos-delay="<?= $delay ?>">
                                <img src="/assets/logo_paguyuban/<?= $fileName ?>" alt="Logo Paguyuban">
                            </div>
                            <?php
                            $delay += 50; 
                            if ($delay > 1000) $delay = 100; 
                        }
                    } else {
                        echo "<p style='color: red;'>Folder assets/logo_paguyuban/ belum ada atau salah nama.</p>";
                    }
                    ?>
                </div>
            </div>
        </section>

        <section class="py-5" style="background-color: var(--primary-dark); color: white;">
            <div class="container" data-aos="fade-up" data-aos-duration="1000">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        
                        <div class="card-elegant mb-5">
                            <h3 class="font-serif text-center mb-2" style="color: var(--accent);">Konfirmasi Kehadiran</h3>
                            <p class="text-center opacity-75 mb-4" style="font-size: 0.9rem;">Silakan konfirmasi kehadiran dan isi buku tamu di bawah ini.</p>
                            
                            <div id="alert-rsvp" class="alert d-none" role="alert"></div>

                            <form id="formRsvp">
                                <?= csrf_field() ?>
                                <input type="hidden" name="tamu_id" value="<?= $tamu['id'] ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label text-warning" style="font-size: 0.9rem;">Nama Lengkap</label>
                                    <input type="text" class="form-control bg-dark text-white border-secondary" name="nama_pengisi" placeholder="Masukkan nama Anda..." required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-warning" style="font-size: 0.9rem;">Kehadiran</label>
                                    <select class="form-select bg-dark text-white border-secondary" name="kehadiran" required>
                                        <option value="" selected disabled>Apakah Anda akan hadir?</option>
                                        <option value="Hadir">Ya, Saya Hadir</option>
                                        <option value="Tidak Hadir">Maaf, Tidak Bisa Hadir</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label text-warning" style="font-size: 0.9rem;">Ucapan & Pesan</label>
                                    <textarea class="form-control bg-dark text-white border-secondary" name="pesan" rows="3" placeholder="Tulis ucapan untuk PUSKOM PATI..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-gold w-100" id="btnSubmitRsvp">
                                    <i class="bi bi-send me-2"></i> Kirim Konfirmasi
                                </button>
                            </form>
                        </div>

                        <div class="divider-custom mb-4"><span style="font-size: 1.5rem;" class="font-serif">Buku Tamu</span></div>
                        
                        <div id="daftar-ucapan">
                            <?php if(empty($daftarPesan)): ?>
                                <p id="pesan-kosong" class="text-center opacity-50 py-5">Belum ada ucapan. Jadilah yang pertama!</p>
                            <?php else: ?>
                                <?php foreach($daftarPesan as $p): ?>
                                    <div class="guest-card" data-aos="fade-up">
                                        <div class="d-flex align-items-start gap-3">
                                            <div class="guest-avatar">
                                                <?= strtoupper(substr(esc($p['nama_pengisi']), 0, 1)) ?>
                                            </div>
                                            <div class="guest-info flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <strong><?= esc($p['nama_pengisi']) ?></strong>
                                                    <span class="badge rounded-pill <?= $p['kehadiran'] == 'Hadir' ? 'bg-success' : 'bg-danger' ?>" style="font-size: 0.65rem;">
                                                        <?= esc($p['kehadiran']) ?>
                                                    </span>
                                                </div>
                                                <p class="mb-0 opacity-75 italic" style="font-size: 0.95rem; line-height: 1.6;">
                                                    "<?= esc($p['pesan']) ?>"
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <section class="py-5 text-center">
            <div class="container" data-aos="fade-up" data-aos-duration="1000">
                <p class="mx-auto mb-5" style="max-width: 600px; opacity: 0.9; line-height: 1.8;">
                    Demikian Undangan ini kami sampaikan, atas perhatian dan kehadiran Bapak/Ibu/saudara/i, kami ucapkan banyak terima kasih.<br><br>
                    <span class="font-serif fs-4" style="color: var(--accent);">Wassalamu'alaikum Wr. Wb.</span>
                </p>

                <div class="row justify-content-center mt-5">
                    <div class="col-5 col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="100">
                        <p class="mb-0" style="color: var(--accent); font-size: 0.9rem;">Ketua Panitia</p>
                        <div class="font-signature my-2">Purwanto</div>
                        <p class="mb-0" style="font-size: 0.9rem;">(Purwanto)</p>
                    </div>
                    <div class="col-5 col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
                        <p class="mb-0" style="color: var(--accent); font-size: 0.9rem;">Sekretaris</p>
                        <div class="font-signature my-2">Supeno</div>
                        <p class="mb-0" style="font-size: 0.9rem;">(Supeno)</p>
                    </div>
                    <div class="col-12 col-md-4 mt-md-0 mt-3" data-aos="zoom-in" data-aos-delay="500">
                        <p class="mb-0" style="color: var(--accent); font-size: 0.9rem;">Mengetahui<br>Ketua Umum PUSKOM PATI</p>
                        <div class="font-signature my-2">Suko Winardi</div>
                        <p class="mb-0" style="font-size: 0.9rem;">(Suko Winardi)</p>
                    </div>
                </div>
            </div>
        </section>

        <div style="height: 100px;"></div> 

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        AOS.init({ once: true, offset: 50 });

        // --- LOGIC SPLASH SCREEN ---
        window.addEventListener('load', function() {
            setTimeout(() => {
                const splash = document.getElementById('splash-screen');
                const cover = document.getElementById('cover');
                
                splash.classList.add('fade-out');
                
                setTimeout(() => {
                    cover.style.opacity = '1';
                }, 500);

            }, 2500); 
        });

        // --- LOGIC BUKA UNDANGAN ---
        function bukaUndangan() {
            let cover = document.getElementById('cover');
            cover.style.opacity = '0';

            setTimeout(() => {
                cover.style.display = 'none';

                let mainContent = document.getElementById('main-content');
                mainContent.style.display = 'block';
                mainContent.style.opacity = '0';

                void mainContent.offsetWidth;

                mainContent.style.transition = 'opacity 2s ease-in';
                mainContent.style.opacity = '1';

                document.body.classList.remove('lock-scroll');

                let music = document.getElementById('bg-music');
                if (music) {
                    music.volume = 0.5;
                    music.play().catch(e => console.log("Play tertahan browser"));
                }
            }, 1500);
        }

        // Countdown (19 April 2026)
        const countDownDate = new Date("Apr 19, 2026 09:00:00").getTime();
        const x = setInterval(function() {
            const now = new Date().getTime();
            const distance = countDownDate - now;
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            document.getElementById("hari").innerHTML = days < 10 ? '0' + days : days;
            document.getElementById("jam").innerHTML = hours < 10 ? '0' + hours : hours;
            document.getElementById("menit").innerHTML = minutes < 10 ? '0' + minutes : minutes;
            document.getElementById("detik").innerHTML = seconds < 10 ? '0' + seconds : seconds;
            if (distance < 0) {
                clearInterval(x);
                document.getElementById("countdown-wrapper").innerHTML = "<h4 class='font-serif text-accent'>Acara Sedang Berlangsung!</h4>";
            }
        }, 1000);

        // RSVP AJAX
        document.getElementById('formRsvp').addEventListener('submit', function(e) {
            e.preventDefault(); 
            let form = this;
            let btnSubmit = document.getElementById('btnSubmitRsvp');
            let alertBox = document.getElementById('alert-rsvp');
            let formData = new FormData(form);
            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengirim...';
            btnSubmit.disabled = true;
            fetch('/undangan/kirim-rsvp', {
                method: 'POST',
                body: formData,
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(response => response.json())
            .then(data => {
                btnSubmit.innerHTML = '<i class="bi bi-send me-2"></i> Kirim Konfirmasi';
                btnSubmit.disabled = false;
                alertBox.classList.remove('d-none', 'alert-success', 'alert-danger');
                if (data.status === 'success') {
                    alertBox.classList.add('alert-success'); 
                    alertBox.innerHTML = data.message; 
                    form.reset(); 
                    
                    let pesanKosong = document.getElementById('pesan-kosong');
                    if(pesanKosong) pesanKosong.style.display = 'none';

                    let badgeColor = data.data.kehadiran === 'Hadir' ? 'bg-success' : 'bg-danger';
                    let inisial = data.data.nama_pengisi.charAt(0).toUpperCase();

                    // HTML baru yang sesuai dengan UI estetik
                    let htmlBaru = `
                        <div class="guest-card" style="border-color: var(--accent); background: rgba(229, 193, 88, 0.1);">
                            <div class="d-flex align-items-start gap-3">
                                <div class="guest-avatar">${inisial}</div>
                                <div class="guest-info flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong>${data.data.nama_pengisi}</strong>
                                        <span class="badge rounded-pill ${badgeColor}" style="font-size: 0.65rem;">
                                            ${data.data.kehadiran}
                                        </span>
                                    </div>
                                    <p class="mb-0 opacity-75">"${data.data.pesan}"</p>
                                </div>
                            </div>
                        </div>
                    `;
                    document.getElementById('daftar-ucapan').insertAdjacentHTML('afterbegin', htmlBaru);
                } else {
                    alertBox.classList.add('alert-danger'); alertBox.innerHTML = data.message;
                }
            })
            .catch(error => {
                btnSubmit.innerHTML = '<i class="bi bi-send me-2"></i> Kirim Konfirmasi'; btnSubmit.disabled = false;
                alertBox.classList.remove('d-none'); alertBox.classList.add('alert-danger'); alertBox.innerHTML = 'Terjadi kesalahan sistem, coba lagi.';
            });
        });
    </script>
</body>
</html>