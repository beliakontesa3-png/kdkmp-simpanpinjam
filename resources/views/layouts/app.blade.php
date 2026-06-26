<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KDKMP</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>

<div class="container-fluid">

    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 text-white vh-100 p-3" style="background-color: #047857;">
            <h3 class="text-center mt-4">KDKMP</h3>

            <hr>

            <ul class="nav flex-column">

                <li class="nav-item">
                    <a href="/" class="nav-link text-white">🏠 Dashboard</a>
                </li>

                <li class="nav-item">
                    <a href="/profil" class="nav-link text-white">👤 Profil</a>
                </li>

                <li class="nav-item">
                    <a href="/simpanan" class="nav-link text-white">💰 Simpanan</a>
                </li>

                <li class="nav-item">
                    <a href="/pinjaman" class="nav-link text-white">💳 Pinjaman</a>
                </li>

                <li class="nav-item">
                    <a href="/pengajuan" class="nav-link text-white">📝 Pengajuan</a>
                </li>

                <li class="nav-item">
                    <a href="/kontak" class="nav-link text-white">📞 Kontak</a>
                </li>

            </ul>

        </div>

        <!-- Content -->
        <div class="col-md-9 col-lg-10 p-4">

            @yield('content')

        </div>

    </div>

</div>

</body>
</html>