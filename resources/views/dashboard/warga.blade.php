<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>POSYANDU JATINEGARA</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('Frontend/assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('Frontend/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('Frontend/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Frontend/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('Frontend/assets/css/main.css') }}" rel="stylesheet">
    <style>
        .card:hover {
            transform: translateY(-8px);
            transition: 0.3s ease;
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .cta-btn img {
            transition: transform 0.3s ease;
        }

        .cta-btn img:hover {
            transform: scale(1.1);
        }
    </style>
</head>

<body class="index-page">

    <header id="header" class="header sticky-top">

        <div class="topbar d-flex align-items-center">
            <div class="container d-flex justify-content-center justify-content-md-between">
                <div class="d-none d-md-flex align-items-center">
                    <i class="bi bi-clock me-1"></i> Monday - Saturday, 8AM to 10PM
                </div>
                <div class="d-flex align-items-center">
                    <i class="bi bi-phone me-1"></i> Call us now +1 5589 55488 55
                </div>
            </div>
        </div><!-- End Top Bar -->

        <div class="branding d-flex align-items-center">

            <div class="container position-relative d-flex align-items-center justify-content-end">
                <a href="index.html" class="logo d-flex align-items-center me-auto">
                    <img src="{{ asset('Frontend/assets/img/logo.png') }}" alt="">
                </a>

                <nav id="navmenu" class="navmenu">
                    <ul>
                        <li><a href="#hero" class="active">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#jadwal-posyandu">Jadwal</a></li>
                        <li><a href="{{ route('frontend.pemeriksaan.balita') }}">Pemeriksaan</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>

                @auth
                    <div class="dropdown d-inline-block ms-4">
                        <a href="#" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ asset('frontend/profile.png') }}" alt="Profile"
                                style="width: 36px; height: 36px; border-radius: 50%; cursor: pointer;">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end mt-2" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                @endauth
            </div>


        </div>

    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">

            <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel"
                data-bs-interval="5000">

                <div class="carousel-item active">
                    <img src="{{ asset('Frontend/assets/img/hero-carousel/hero-carousel-1.png') }}" alt="">
                </div><!-- End Carousel Item -->

                <div class="carousel-item">
                    <img src="{{ asset('Frontend/assets/img/hero-carousel/hero-carousel-2.png') }}" alt="">
                </div><!-- End Carousel Item -->

                <div class="carousel-item">
                    <img src="{{ asset('Frontend/assets/img/hero-carousel/hero-carousel-3.png') }}" alt="">
                </div><!-- End Carousel Item -->

                <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
                </a>

                <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
                    <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
                </a>

                <ol class="carousel-indicators"></ol>

            </div>

        </section><!-- /Hero Section -->

        <!-- Featured Services Section -->
        <section id="featured-services" class="featured-services section">

            <div class="container">

                <div class="row gy-4">

                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-item position-relative">
                            <div class="icon"><i class="fas fa-baby icon"></i></div>
                            <h4><a href="#" class="stretched-link">Pemeriksaan Balita</a></h4>
                            <p>Pemeriksaan rutin pertumbuhan dan perkembangan balita, termasuk penimbangan berat dan
                                pengukuran tinggi badan.</p>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-item position-relative">
                            <div class="icon"><i class="fas fa-user-nurse icon"></i></div>
                            <h4><a href="#" class="stretched-link">Pemeriksaan Ibu Hamil</a></h4>
                            <p>Pemeriksaan kesehatan ibu hamil secara berkala untuk memantau kondisi kehamilan dan
                                janin.</p>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-item position-relative">
                            <div class="icon"><i class="fas fa-user-clock icon"></i></div>
                            <h4><a href="#" class="stretched-link">Pelayanan Lansia</a></h4>
                            <p>Pelayanan kesehatan dasar untuk warga lanjut usia, termasuk pemeriksaan tekanan darah dan
                                konsultasi ringan.</p>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="400">
                        <div class="service-item position-relative">
                            <div class="icon"><i class="fas fa-syringe icon"></i></div>
                            <h4><a href="#" class="stretched-link">Imunisasi</a></h4>
                            <p>Pemberian imunisasi dasar lengkap kepada bayi dan balita untuk mencegah penyakit menular.
                            </p>
                        </div>
                    </div><!-- End Service Item -->

                </div>

            </div>

        </section>

        <!-- /Featured Services Section -->

        <!-- Call To Action Section -->
        <section id="call-to-action" class="call-to-action section accent-background">

            <div class="container">
                <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
                    <div class="col-xl-10">
                        <div class="text-center">
                            <h3>Ingin Kesehatan Keluarga Terjaga?</h3>
                            <p>Datang ke Posyandu terdekat untuk memantau kesehatan balita, ibu hamil, dan lansia secara
                                rutin dan gratis!</p>
                            <a class="cta-btn" href="#jadwal-posyandu">Lihat Jadwal Posyandu</a>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <!-- /Call To Action Section -->

        <!-- About Section -->
        <section id="about" class="about section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Tentang Posyandu</h2>
                <p>Kenali lebih dekat peran dan kontribusi Posyandu dalam menjaga kesehatan masyarakat</p>
            </div><!-- End Section Title -->

            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
                        <img src="{{ asset('Frontend/assets/img/posyandu.png') }}" class="img-fluid"
                            alt="Tentang Posyandu">
                    </div>
                    <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
                        <h3>Peran Posyandu dalam Meningkatkan Kesehatan Ibu dan Anak di Desa Tanjungsari</h3>
                        <p class="fst-italic">
                            Posyandu (Pos Pelayanan Terpadu) adalah layanan kesehatan berbasis masyarakat
                            yang bertujuan untuk memantau dan meningkatkan derajat kesehatan warga, terutama ibu hamil,
                            balita, dan lansia.
                        </p>
                        <ul>
                            <li><i class="bi bi-check2-all"></i> Memberikan layanan pemeriksaan kesehatan rutin bagi
                                balita dan ibu hamil.</li>
                            <li><i class="bi bi-check2-all"></i> Menyediakan imunisasi dasar untuk anak-anak usia dini.
                            </li>
                            <li><i class="bi bi-check2-all"></i> Menjadi sarana edukasi tentang gizi, tumbuh kembang
                                anak, dan kesehatan lansia.</li>
                        </ul>
                        <p>
                            Dengan dukungan kader kesehatan dan tenaga medis, Posyandu hadir sebagai bentuk nyata
                            gotong royong dalam meningkatkan kualitas hidup masyarakat desa secara berkelanjutan.
                        </p>
                    </div>
                </div>
            </div>

        </section>
        <!-- /About Section -->

        <!-- Jadwal Kegiatan Posyandu -->
        <section id="jadwal-posyandu" class="section bg-light py-5">
            <div class="container" data-aos="fade-up">
                <!-- Section Title -->
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Jadwal Kegiatan Posyandu</h2>
                    <p class="text-muted">Informasi kegiatan Posyandu yang akan datang di Desa Tanjungsari</p>
                </div>

                <div class="row justify-content-center">
                    @forelse ($kegiatan as $item)
                        <div class="col-lg-4 col-md-6 mb-4 d-flex" data-aos="fade-up" data-aos-delay="100">
                            <div class="card border-0 shadow rounded-4 w-100">
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-semibold mb-2">
                                        <i
                                            class="bi bi-calendar-check-fill text-primary me-2"></i>{{ $item->nama_kegiatan }}
                                    </h5>
                                    <ul class="list-unstyled mb-3">
                                        <li><i class="bi bi-clock me-2 text-success"></i>
                                            <strong>{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->translatedFormat('d F Y') }}</strong>
                                        </li>
                                        <li><i class="bi bi-geo-alt-fill me-2 text-danger"></i>{{ $item->lokasi }}
                                        </li>
                                    </ul>
                                    <p class="text-muted mb-0">
                                        {{ Str::limit($item->deskripsi, 120) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p class="text-muted">Belum ada kegiatan posyandu yang dijadwalkan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Contact</h2>
            </div><!-- End Section Title -->

            <div class="mb-5" data-aos="fade-up" data-aos-delay="200">
                <iframe style="border:0; width: 100%; height: 370px;"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126709.91138308252!2d109.1475384870354!3d-7.046285285882871!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fea8b70705851%3A0x4027a76e352f8e0!2sKec.%20Jatinegara%2C%20Kabupaten%20Tegal%2C%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1753193387609!5m2!1sid!2sid"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <!-- End Google Maps -->

        </section><!-- /Contact Section -->

    </main>

    <footer id="footer" class="footer light-background">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="{{ url('/') }}" class="logo d-flex align-items-center">
                        <span class="sitename">Posyandu Jatinegara</span>
                    </a>
                    <div class="footer-contact pt-3">
                        <p>Jl. Sehat No.1</p>
                        <p>Kecamatan Jatinegara, Kab. Tegal</p>
                        <p class="mt-3"><strong>Email:</strong> <span>posyandu.jatinegara@gmail.com</span></p>
                        <p><strong>Telepon:</strong> <span>+62 812-3456-7890</span></p>
                    </div>
                    <div class="social-links d-flex mt-4">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>© {{ date('Y') }} <strong class="sitename">Posyandu Jatinegara</strong>. All Rights Reserved</p>
        </div>

    </footer>


    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('Frontend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('Frontend/assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('Frontend/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('Frontend/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('Frontend/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('Frontend/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('Frontend/assets/js/main.js') }}"></script>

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

</body>

</html>
