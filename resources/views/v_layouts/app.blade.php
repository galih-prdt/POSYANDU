<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POSYANDU JATINEGARA</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Template/assets/css/bootstrap.css') }}">

    <link rel="stylesheet" href="{{ asset('Template/assets/vendors/simple-datatables/style.css') }}">

    <link rel="stylesheet" href="{{ asset('Template/assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- <link rel="stylesheet" href="{{ asset('Template/assets/vendors/bootstrap-icons/bootstrap-icons.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('Template/assets/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('Template/assets/images/favicon.svg') }}" type="image/x-icon">
</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                            <a href="index.html"><img src="{{ asset('Template/assets/images/logo/logo.png') }}"
                                    alt="Logo" srcset=""></a>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i
                                    class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        {{-- Dashboard --}}
                        <li class="sidebar-item {{ Request::is('dashboard') ? 'active' : '' }}">
                            <a href="{{ route('dashboard') }}" class="sidebar-link">
                                <i class="bi bi-speedometer2"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        @if (Auth::user()->role === 'petugas')
                            {{-- Hanya untuk Petugas --}}
                            <li class="sidebar-item {{ Request::routeIs('user.*') ? 'active' : '' }}">
                                <a href="{{ route('user.index') }}" class="sidebar-link">
                                    <i class="bi bi-person-bounding-box"></i>
                                    <span>User</span>
                                </a>
                            </li>
                        @endif

                        {{-- Master Pasien Dropdown --}}
                        <li
                            class="sidebar-item has-sub
        {{ Request::routeIs('balita.*') || Request::routeIs('ibu_hamil.*') || Request::routeIs('lansia.*') ? 'active' : '' }}">
                            <a href="#" class="sidebar-link">
                                <i class="bi bi-people-fill"></i>
                                <span>Master Pasien</span>
                            </a>
                            <ul
                                class="submenu {{ Request::routeIs('balita.*') || Request::routeIs('ibu_hamil.*') || Request::routeIs('lansia.*') ? 'd-block' : '' }}">
                                <li class="submenu-item {{ Request::routeIs('balita.*') ? 'active' : '' }}">
                                    <a href="{{ route('balita.index') }}">Balita</a>
                                </li>
                                <li class="submenu-item {{ Request::routeIs('ibu_hamil.*') ? 'active' : '' }}">
                                    <a href="{{ route('ibu_hamil.index') }}">Ibu Hamil</a>
                                </li>
                                <li class="submenu-item {{ Request::routeIs('lansia.*') ? 'active' : '' }}">
                                    <a href="{{ route('lansia.index') }}">Lansia</a>
                                </li>
                            </ul>
                        </li>

                        {{-- Master Pemeriksaan Dropdown --}}
                        <li
                            class="sidebar-item has-sub
        {{ Request::routeIs('pemeriksaan_balita.*') || Request::routeIs('pemeriksaan_ibu_hamil.*') || Request::routeIs('pemeriksaan_lansia.*') ? 'active' : '' }}">
                            <a href="#" class="sidebar-link">
                                <i class="bi bi-journal-medical"></i>
                                <span>Master Pemeriksaan</span>
                            </a>
                            <ul
                                class="submenu {{ Request::routeIs('pemeriksaan_balita.*') || Request::routeIs('pemeriksaan_ibu_hamil.*') || Request::routeIs('pemeriksaan_lansia.*') ? 'd-block' : '' }}">
                                <li
                                    class="submenu-item {{ Request::routeIs('pemeriksaan_balita.*') ? 'active' : '' }}">
                                    <a href="{{ route('pemeriksaan_balita.index') }}">Pemeriksaan Balita</a>
                                </li>
                                <li
                                    class="submenu-item {{ Request::routeIs('pemeriksaan_ibu_hamil.*') ? 'active' : '' }}">
                                    <a href="{{ route('pemeriksaan_ibu_hamil.index') }}">Pemeriksaan Ibu Hamil</a>
                                </li>
                                <li
                                    class="submenu-item {{ Request::routeIs('pemeriksaan_lansia.*') ? 'active' : '' }}">
                                    <a href="{{ route('pemeriksaan_lansia.index') }}">Pemeriksaan Lansia</a>
                                </li>
                            </ul>
                        </li>

                        {{-- Kegiatan Posyandu --}}
                        <li class="sidebar-item {{ Request::routeIs('kegiatan_posyandu.*') ? 'active' : '' }}">
                            <a href="{{ route('kegiatan_posyandu.index') }}" class="sidebar-link">
                                <i class="bi bi-calendar-event"></i>
                                <span>Kegiatan Posyandu</span>
                            </a>
                        </li>

                        <li class="sidebar-title">Authentication</li>

                        {{-- Logout --}}
                        <li class="sidebar-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link sidebar-link w-100 text-start"
                                    style="text-decoration: none;">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>

                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>POSYANDU JATINEGARA</h3>
                            <p class="text-subtitle text-muted">
                                Selamat Datang Mas,
                                {{-- {{ Auth::user()->name }} --}}
                            </p>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                @yield('content')
            </div>

            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>2025 &copy; Posyandu Jatinnegara</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @yield('scripts')
    <script src="{{ asset('Template/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('Template/assets/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('Template/assets/vendors/simple-datatables/simple-datatables.js') }}"></script>
    <script>
        // Simple Datatable
        let table1 = document.querySelector('#table1');
        let dataTable = new simpleDatatables.DataTable(table1);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}"
            });
        </script>
    @endif

    <script src="{{ asset('Template/assets/js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>
