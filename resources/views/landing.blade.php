<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bengkel JD </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        :root {
            --black: #0b0b0b;
            --metal: #1f2933;
            --gray: #6b7280;
            --light: #f9fafb;
            --border: #e5e7eb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Inter, system-ui, sans-serif;
            background: #fff;
            color: var(--black);
        }

        /* ================= NAVBAR ================= */
        header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255,255,255,.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
        }

        header h1 {
            font-size: 17px;
            letter-spacing: 1px;
            font-weight: 600;
        }

        nav a {
            font-size: 13px;
            text-transform: uppercase;
            text-decoration: none;
            color: var(--metal);
            margin-left: 22px;
            transition: .25s;
        }

        nav a:hover {
            opacity: .6;
        }

        .nav-login {
            padding: 7px 16px;
            border: 1px solid var(--black);
            border-radius: 999px;
            font-weight: 600;
        }

        /* ================= HERO ================= */
        .hero {
            position: relative;
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;

            background-image: url('{{ asset('vendor/adminlte/dist/img/bengkel1.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,.55);
        }

        .hero-inner {
            position: relative;
            max-width: 960px;
            text-align: center;
            color: #fff;
            animation: fadeIn .8s ease;
        }

        .hero h2 {
            font-size: 44px;
            margin-bottom: 18px;
            line-height: 1.2;
        }

        .hero p {
            max-width: 680px;
            margin: auto;
            color: #e5e7eb;
            font-size: 16px;
            line-height: 1.7;
        }

        .hero-actions {
            margin-top: 38px;
        }

        .btn {
            display: inline-block;
            padding: 13px 30px;
            border-radius: 999px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .7px;
            transition: .3s;
            margin: 6px;
        }

        .btn-primary {
            background: #fff;
            color: var(--black);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            opacity: .85;
        }

        .btn-outline {
            border: 1px solid #fff;
            color: #fff;
        }

        .btn-outline:hover {
            background: #fff;
            color: var(--black);
        }

        /* ================= SECTION ================= */
        .section {
            padding: 80px 20px;
            max-width: 1200px;
            margin: auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h3 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .section-title p {
            color: var(--gray);
        }

        /* ================= SERVICES ================= */
        .services {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px,1fr));
            gap: 26px;
        }

        .card {
            border: 1px solid var(--border);
            padding: 34px 28px;
            transition: .35s;
            background: #fff;
        }

        .card:hover {
            border-color: var(--black);
            transform: translateY(-6px);
        }

        .card h4 {
            margin-bottom: 10px;
            font-size: 18px;
        }

        .card p {
            font-size: 14px;
            color: var(--gray);
            line-height: 1.6;
        }

        /* ================= GALLERY ================= */
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px,1fr));
            gap: 18px;
        }

        .photo-card {
            border-radius: 14px;
            aspect-ratio: 4/3;
            background-size: cover;
            background-position: center;
            transition: .4s;
        }

        .photo-card:hover {
            transform: scale(1.03);
        }

        /* ================= CONTACT ================= */
        .contact {
            background: #f9fafb;
            border-top: 1px solid var(--border);
            padding: 70px 20px;
            text-align: center;
        }

        footer {
            padding: 22px;
            font-size: 6px;
            color: var(--gray);
            text-align: center;
        }

        @media (max-width: 768px) {
            .hero h2 {
                font-size: 34px;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<header>
    <h1>BENGKEL JD</h1>
    <nav>
        <a href="#layanan">Layanan</a>
        <a href="#galeri">Galeri</a>
        <a href="#kontak">Kontak</a>

        @auth
            <a href="{{ route('admin.dashboard') }}" class="nav-login">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="nav-login">Login</a>
        @endauth
    </nav>
</header>

<section class="hero">
    <div class="hero-inner">
        <h2>Precision Automotive Service</h2>
        <p>
            Bengkel JD menghadirkan layanan servis kendaraan dengan standar
            profesional dan pendekatan modern berbasis kualitas.
        </p>

        <div class="hero-actions">
            <a href="https://wa.me/6281283650292" target="_blank" class="btn btn-primary">
                Hubungi WhatsApp
            </a>

            @guest
            <a href="{{ route('login') }}" class="btn btn-outline">
                Login Sistem
            </a>
            @endguest
        </div>
    </div>
</section>

<section id="layanan" class="section">
    <div class="section-title">
        <h3>Layanan Kami</h3>
        <p>Standar servis presisi dan terpercaya</p>
    </div>

    <div class="services">
        <div class="card">
            <h4>Service Berkala</h4>
            <p>Perawatan rutin untuk performa kendaraan optimal.</p>
        </div>
        <div class="card">
            <h4>Ganti Oli & Fluida</h4>
            <p>Fluida sesuai standar dan spesifikasi pabrikan.</p>
        </div>
        <div class="card">
            <h4>Tune Up Mesin</h4>
            <p>Optimasi tenaga dan efisiensi mesin.</p>
        </div>
        <div class="card">
            <h4>Sistem Rem</h4>
            <p>Pemeriksaan dan perbaikan sistem pengereman.</p>
        </div>
    </div>
</section>

<section id="galeri" class="section">
    <div class="section-title">
        <h3>Workshop Gallery</h3>
        <p>Lingkungan kerja profesional kami</p>
    </div>

    <div class="gallery">
        <div class="photo-card" style="background-image:url('{{ asset('vendor/adminlte/dist/img/bengkel1.jpg') }}')"></div>
        <div class="photo-card" style="background-image:url('{{ asset('vendor/adminlte/dist/img/bengkel2.jpg') }}')"></div>
        <div class="photo-card" style="background-image:url('{{ asset('vendor/adminlte/dist/img/shop1.jpg') }}')"></div>
        <div class="photo-card" style="background-image:url('{{ asset('vendor/adminlte/dist/img/bengkel3.jpeg') }}')"></div>
    </div>
</section>

<section id="kontak" class="contact">
    <h3>Kontak Bengkel JD</h3>
    <p>
        Talang Babungo, Hiliran Gumanti, Kabupaten Solok, Sumatera Barat
    </p>
    <p>WhatsApp: 0812-3456-7890</p>
</section>

<footer>
    © {{ date('Y') }} Bengkel JD. All rights reserved.
</footer>

</body>
</html>
