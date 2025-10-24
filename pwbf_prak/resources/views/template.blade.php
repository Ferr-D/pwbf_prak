<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSHP Universitas Airlangga</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #f9fafc;
        }
        nav.navbar {
            background: linear-gradient(90deg, #0039a6, #00c6a9);
        }
        nav a.nav-link {
            color: white !important;
            font-weight: 500;
        }
        nav a.nav-link:hover {
            color: #ffe600 !important;
        }
        footer {
            background: linear-gradient(90deg, #00c6a9, #0039a6);
            color: white;
            text-align: center;
            padding: 12px;
            margin-top: 50px;
        }
        .hero {
            width: 100%;
            height: 70vh;
            background: url('{{ asset("images/rshp.png") }}') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-shadow: 0 2px 8px rgba(0,0,0,0.6);
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="/home">
                <i class="bi bi-hospital"></i> RSHP Unair
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a href="/home" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="/layanan" class="nav-link">Layanan</a></li>
                    <li class="nav-item"><a href="/struktur" class="nav-link">Struktur</a></li>
                    <li class="nav-item"><a href="/visimisi" class="nav-link">Visi & Misi</a></li>
                    <li class="nav-item"><a href="/login" class="nav-link">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten halaman -->
    <main class="container py-5">
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Rumah Sakit Hewan Pendidikan - Universitas Airlangga</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
