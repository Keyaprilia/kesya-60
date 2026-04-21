<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Aplikasi Pengaduan Aspirasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --pink-main: #e91e63;
            --pink-hover: #d81b60;
            --pink-soft: #fce4ec;
        }

        body {
            background: linear-gradient(135deg, #fce4ec, #f8bbd0);
        }

        /* SIDEBAR */
        .bg-pink {
            background: linear-gradient(180deg, #e91e63, #d81b60) !important;
        }

        aside {
            box-shadow: 4px 0 20px rgba(0,0,0,0.08);
        }

        /* NAV */
        .nav-active {
            background: white !important;
            color: var(--pink-main) !important;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .nav-inactive {
            color: rgba(255,255,255,0.75);
            transition: 0.3s;
            border-radius: 12px;
        }

        .nav-inactive:hover {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(4px);
        }

        /* USER CARD */
        .user-card {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
        }

        /* BUTTON */
        .btn-pink-outline {
            border: 1px solid white;
            color: white;
            transition: 0.3s;
        }

        .btn-pink-outline:hover {
            background: white;
            color: var(--pink-main);
            transform: scale(1.05);
        }

        /* TOPBAR */
        .topbar {
            height: 56px;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #eee;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        .text-pink {
            color: var(--pink-main);
        }

        /* CONTENT AREA (biar kayak card login) */
        .content-wrapper {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body class="m-0">
    @php
        $isAuthPage = request()->is('login') || request()->is('register');

        $role = auth()->user()->role ?? null;
        $userName = auth()->user()->name ?? null;

        $isActive = function ($pattern) {
            return request()->is($pattern);
        };

        $navItem = function ($href, $label, $pattern) use ($isActive) {
            $active = $isActive($pattern);
            return '
            <a href="' . $href . '"
               class="d-block text-decoration-none px-3 py-2 mb-2 ' .
               ($active ? 'nav-active' : 'nav-inactive') . '">
                ' . $label . '
            </a>';
        };
    @endphp

    @if ($isAuthPage)
        <main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
            <div class="w-100">
                @yield('content')
            </div>
        </main>
    @else
        <div class="container-fluid p-0">
            <div class="row g-0 vh-100">

                <!-- SIDEBAR -->
                <aside class="col-12 col-md-3 col-lg-2 bg-pink d-flex flex-column vh-100">

                    <div class="p-3 border-bottom border-white border-opacity-25">
                        <div class="text-white fw-bold">LaporSekolah</div>
                        <small class="text-white-50">Pengaduan Sekolah</small>
                    </div>

                    <div class="px-3 pt-3 flex-grow-1">
                        @if ($role === 'siswa')
                            {!! $navItem('/dashboard', 'Dashboard', 'dashboard') !!}
                            {!! $navItem('/aspirasi', 'Aspirasi Saya', 'aspirasi*') !!}
                        @endif

                        @if ($role === 'admin')
                            {!! $navItem('/admin/dashboard', 'Dashboard', 'admin/dashboard') !!}
                            {!! $navItem('/admin/aspirasi', 'Data Aspirasi', 'admin/aspirasi*') !!}
                            {!! $navItem('/admin/kategori', 'Kategori', 'admin/kategori*') !!}
                            {!! $navItem('/admin/users', 'Manajemen User', 'admin/users*') !!}
                        @endif
                    </div>

                    <div class="px-3 pb-3 mt-auto">
                        <div class="user-card rounded-3 p-3 text-white">
                            @if ($role)
                                <div class="fw-semibold text-truncate">{{ $userName }}</div>
                                <small class="text-white-50 text-capitalize">{{ $role }}</small>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                                @csrf
                                <button type="submit" class="btn btn-pink-outline btn-sm w-100 rounded-pill">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>

                </aside>

                <!-- MAIN -->
                <main class="col-12 col-md-9 col-lg-10 vh-100 overflow-auto">

                    <!-- TOPBAR -->


                    <!-- CONTENT -->
                    <div class="p-3 p-md-4">
                        <div class="content-wrapper">
                            @yield('content')
                        </div>
                    </div>

                </main>

            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
