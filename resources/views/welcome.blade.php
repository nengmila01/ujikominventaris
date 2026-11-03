<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f172a">

    <title>SMAKNIS Inventaris | Sistem Informasi Inventaris Sekolah</title>

    <meta name="description" content="Sistem Informasi Inventaris SMAKNIS untuk pengelolaan aset, pencatatan barang, peminjaman, dan laporan inventaris sekolah.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            950: '#0b1730',
                            900: '#102344',
                            800: '#18365f',
                        },
                        accent: {
                            500: '#2684db',
                            600: '#1769b2',
                        }
                    },
                    boxShadow: {
                        soft: '0 10px 40px rgba(15, 23, 42, 0.06)',
                        card: '0 20px 60px rgba(15, 23, 42, 0.10)',
                    }
                }
            }
        }
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .hero-grid {
            background-image:
                linear-gradient(rgba(37, 99, 235, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(37, 99, 235, 0.035) 1px, transparent 1px);
            background-size: 42px 42px;
        }

        .hero-glow {
            background: radial-gradient(
                circle,
                rgba(37, 99, 235, 0.11) 0%,
                rgba(37, 99, 235, 0) 70%
            );
        }

        .feature-card {
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 50px rgba(15, 23, 42, 0.09);
        }

        .nav-link {
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: #2563eb;
        }

        .dashboard-line {
            background: linear-gradient(90deg, #2563eb, #38bdf8);
        }
    </style>
</head>

<body class="bg-white text-slate-800 antialiased">

    <!-- ========================================== -->
    <!-- NAVIGATION BAR -->
    <!-- ========================================== -->

    <header class="fixed top-0 left-0 w-full z-50 bg-white/95 backdrop-blur-xl border-b border-slate-200/80">

        <nav class="max-w-7xl mx-auto px-5 lg:px-8 h-[76px] flex items-center justify-between">

            <!-- Logo -->
            <a href="#beranda" class="flex items-center gap-3">

                <div class="w-11 h-11 bg-navy-950 rounded-xl flex items-center justify-center shadow-lg shadow-blue-950/15">
                    <i class="fa-solid fa-boxes-stacked text-white text-lg"></i>
                </div>

                <div>
                    <h1 class="font-extrabold text-[17px] tracking-tight text-navy-950">
                        SMAKNIS
                        <span class="text-blue-600">Inventaris</span>
                    </h1>

                    <p class="text-[10px] font-semibold tracking-[2px] text-slate-400 uppercase">
                        Asset Management System
                    </p>
                </div>

            </a>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center gap-9">

                <a href="#beranda" class="nav-link text-sm font-semibold text-blue-600">
                    Beranda
                </a>

                <a href="#fasilitas" class="nav-link text-sm font-semibold text-slate-600">
                    Fasilitas
                </a>

            </div>

            <!-- Login Button -->
            <div class="hidden lg:block">

                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 bg-navy-950 hover:bg-blue-800 text-white px-5 py-3 rounded-lg text-sm font-bold transition-all duration-300 shadow-lg shadow-blue-950/15">

                    <i class="fa-solid fa-right-to-bracket"></i>
                    Masuk Aplikasi

                </a>

            </div>

            <!-- Mobile Menu Button -->
            <button id="menuButton"
                    type="button"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    class="lg:hidden w-10 h-10 flex items-center justify-center rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">

                <i id="menuIcon" class="fa-solid fa-bars text-lg"></i>

            </button>

        </nav>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-t border-slate-100">

            <div class="max-w-7xl mx-auto px-5 py-5 space-y-4">

                <a href="#beranda" class="block text-sm font-semibold text-slate-700">
                    Beranda
                </a>

                <a href="#fasilitas" class="block text-sm font-semibold text-slate-700">
                    Fasilitas
                </a>

                <a href="#inventaris" class="block text-sm font-semibold text-slate-700">
                    Cek Barang
                </a>

                <a href="#laporan" class="block text-sm font-semibold text-slate-700">
                    Laporan
                </a>

                <a href="{{ route('login') }}"
                   class="flex items-center justify-center gap-2 bg-navy-950 text-white px-5 py-3 rounded-lg text-sm font-bold">

                    <i class="fa-solid fa-right-to-bracket"></i>
                    Masuk Aplikasi

                </a>

            </div>

        </div>

    </header>


    <!-- ========================================== -->
    <!-- HERO SECTION -->
    <!-- ========================================== -->

    <section id="beranda" class="relative overflow-hidden pt-36 lg:pt-44 pb-24 hero-grid">

        <div class="absolute -top-40 -right-40 w-[600px] h-[600px] rounded-full hero-glow pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10">

            <div class="grid lg:grid-cols-2 gap-16 lg:gap-12 items-center">

                <!-- Hero Content -->
                <div>

                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-blue-50 border border-blue-100 mb-7">

                        <span class="w-2 h-2 rounded-full bg-blue-600"></span>

                        <span class="text-xs font-bold tracking-wide text-blue-800">
                            SISTEM INFORMASI INVENTARIS SEKOLAH
                        </span>

                    </div>

                    <!-- Heading -->
                    <h2 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold text-navy-950 leading-[1.2] tracking-tight mb-7">

                        Manajemen Aset Sekolah yang

                        <span class="text-blue-600">
                            Akurat, Transparan,
                        </span>

                        dan Terintegrasi.

                    </h2>

                    <!-- Description -->
                    <p class="text-base lg:text-[17px] text-slate-500 leading-8 max-w-xl mb-9">

                        Kelola seluruh inventaris sekolah dalam satu sistem.
                        Mulai dari pencatatan barang, pemantauan kondisi aset,
                        hingga pengelolaan peminjaman secara lebih terstruktur
                        dan efisien.

                    </p>

                    <!-- CTA -->
                    <div class="flex flex-col sm:flex-row gap-3 mb-12">

                        <a href="{{ route('login') }}"
                           class="inline-flex items-center justify-center gap-3 px-7 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-sm shadow-xl shadow-blue-600/20 transition-all duration-300">

                            Mulai Kelola

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                        <a href="#inventaris"
                           class="inline-flex items-center justify-center gap-3 px-7 py-4 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 rounded-xl font-bold text-sm transition-all duration-300">

                            <i class="fa-solid fa-magnifying-glass text-blue-600"></i>

                            Cek Inventaris Terbuka

                        </a>

                    </div>

                    <!-- Trust Information -->
                    <div class="flex flex-wrap items-center gap-6">

                        <div class="flex items-center gap-2.5">

                            <div class="w-9 h-9 rounded-full bg-blue-50 flex items-center justify-center">
                                <i class="fa-solid fa-shield-halved text-blue-600 text-sm"></i>
                            </div>

                            <div>
                                <p class="text-xs font-bold text-slate-800">
                                    Data Terpusat
                                </p>
                                <p class="text-[10px] text-slate-400">
                                    Pengelolaan terorganisir
                                </p>
                            </div>

                        </div>

                        <div class="w-px h-8 bg-slate-200"></div>

                        <div class="flex items-center gap-2.5">

                            <div class="w-9 h-9 rounded-full bg-emerald-50 flex items-center justify-center">
                                <i class="fa-solid fa-chart-line text-emerald-600 text-sm"></i>
                            </div>

                            <div>
                                <p class="text-xs font-bold text-slate-800">
                                    Monitoring Aset
                                </p>
                                <p class="text-[10px] text-slate-400">
                                    Informasi lebih jelas
                                </p>
                            </div>

                        </div>

                    </div>

                </div>


                <!-- Dashboard Mockup -->
                <div class="relative">

                    <!-- Decorative -->
                    <div class="absolute -top-10 -right-10 w-52 h-52 bg-blue-100 rounded-full blur-3xl opacity-60"></div>

                    <div class="absolute -bottom-10 -left-10 w-52 h-52 bg-cyan-100 rounded-full blur-3xl opacity-60"></div>

                    <!-- Dashboard -->
                    <div class="relative bg-white rounded-2xl shadow-card border border-slate-200 overflow-hidden">

                        <!-- Dashboard Header -->
                        <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">

                            <div class="flex items-center gap-3">

                                <div class="w-9 h-9 bg-navy-950 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-chart-pie text-white text-sm"></i>
                                </div>

                                <div>
                                    <h3 class="text-sm font-extrabold text-navy-950">
                                        Dashboard Inventaris
                                    </h3>

                                    <p class="text-[10px] text-slate-400">
                                        Ringkasan data inventaris sekolah
                                    </p>
                                </div>

                            </div>

                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-full">
                                <i class="fa-solid fa-circle text-[6px] mr-1"></i>
                                Sistem Aktif
                            </span>

                        </div>


                        <!-- Dashboard Content -->
                        <div class="p-6">

                            <div class="flex items-center justify-between mb-5">

                                <div>
                                    <p class="text-xs text-slate-400 font-medium">
                                        Ringkasan Inventaris
                                    </p>

                                    <h4 class="text-xl font-extrabold text-navy-950 mt-1">
                                        Data Aset Sekolah
                                    </h4>
                                </div>

                                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                                    <i class="fa-solid fa-boxes-stacked text-blue-600"></i>
                                </div>

                            </div>


                            <!-- Dashboard Statistics -->
                            <div class="grid grid-cols-2 gap-3 mb-6">

                                <div class="bg-slate-50 border border-slate-100 rounded-xl p-4">

                                    <div class="flex items-center justify-between mb-3">

                                        <span class="text-[11px] font-semibold text-slate-400">
                                            Total Barang
                                        </span>

                                        <i class="fa-solid fa-box text-blue-500"></i>

                                    </div>

                                    <h5 class="text-2xl font-extrabold text-navy-950">
                                        1.250
                                    </h5>

                                    <p class="text-[10px] text-emerald-600 mt-1 font-semibold">
                                        <i class="fa-solid fa-arrow-up"></i>
                                        Data inventaris
                                    </p>

                                </div>


                                <div class="bg-slate-50 border border-slate-100 rounded-xl p-4">

                                    <div class="flex items-center justify-between mb-3">

                                        <span class="text-[11px] font-semibold text-slate-400">
                                            Ruangan
                                        </span>

                                        <i class="fa-solid fa-building text-indigo-500"></i>

                                    </div>

                                    <h5 class="text-2xl font-extrabold text-navy-950">
                                        24
                                    </h5>

                                    <p class="text-[10px] text-slate-400 mt-1 font-semibold">
                                        Ruang dan laboratorium
                                    </p>

                                </div>

                            </div>


                            <!-- Asset Condition -->
                            <div class="border border-slate-100 rounded-xl p-4 mb-5">

                                <div class="flex justify-between items-center mb-4">

                                    <h5 class="text-xs font-bold text-navy-950">
                                        Kondisi Barang
                                    </h5>

                                    <span class="text-[10px] text-slate-400">
                                        Ringkasan ilustrasi
                                    </span>

                                </div>

                                <div class="space-y-4">

                                    <!-- Good -->
                                    <div>

                                        <div class="flex justify-between text-[11px] mb-2">
                                            <span class="text-slate-500 font-semibold">
                                                Kondisi Baik
                                            </span>

                                            <span class="text-slate-800 font-bold">
                                                82%
                                            </span>
                                        </div>

                                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full w-[82%] bg-blue-600 rounded-full"></div>
                                        </div>

                                    </div>


                                    <!-- Minor Damage -->
                                    <div>

                                        <div class="flex justify-between text-[11px] mb-2">
                                            <span class="text-slate-500 font-semibold">
                                                Rusak Ringan
                                            </span>

                                            <span class="text-slate-800 font-bold">
                                                13%
                                            </span>
                                        </div>

                                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full w-[13%] bg-amber-400 rounded-full"></div>
                                        </div>

                                    </div>


                                    <!-- Major Damage -->
                                    <div>

                                        <div class="flex justify-between text-[11px] mb-2">
                                            <span class="text-slate-500 font-semibold">
                                                Rusak Berat
                                            </span>

                                            <span class="text-slate-800 font-bold">
                                                5%
                                            </span>
                                        </div>

                                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full w-[5%] bg-rose-500 rounded-full"></div>
                                        </div>

                                    </div>

                                </div>

                            </div>


                            <!-- Recent Activity -->
                            <div>

                                <div class="flex justify-between items-center mb-4">

                                    <h5 class="text-xs font-bold text-navy-950">
                                        Aktivitas Inventaris
                                    </h5>

                                    <span class="text-[10px] text-blue-600 font-bold">
                                        Contoh
                                    </span>

                                </div>

                                <div class="space-y-3">

                                    <div class="flex items-center gap-3">

                                        <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center">
                                            <i class="fa-solid fa-plus text-emerald-600 text-xs"></i>
                                        </div>

                                        <div class="flex-1">
                                            <p class="text-[11px] font-bold text-slate-700">
                                                Penambahan barang
                                            </p>

                                            <p class="text-[10px] text-slate-400">
                                                Inventaris baru tercatat
                                            </p>
                                        </div>

                                        <span class="text-[10px] text-slate-400">
                                            Masuk
                                        </span>

                                    </div>


                                    <div class="flex items-center gap-3">

                                        <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center">
                                            <i class="fa-solid fa-arrow-right-arrow-left text-amber-600 text-xs"></i>
                                        </div>

                                        <div class="flex-1">
                                            <p class="text-[11px] font-bold text-slate-700">
                                                Mutasi inventaris
                                            </p>

                                            <p class="text-[10px] text-slate-400">
                                                Perubahan lokasi barang
                                            </p>
                                        </div>

                                        <span class="text-[10px] text-slate-400">
                                            Mutasi
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- Dashboard Footer -->
                        <div class="bg-slate-50 border-t border-slate-100 px-6 py-4 flex items-center justify-between">

                            <span class="text-[10px] font-semibold text-slate-400">
                                SMAKNIS INVENTARIS
                            </span>

                            <span class="text-[10px] text-slate-400">
                                Asset Management
                            </span>

                        </div>

                    </div>


                    <!-- Floating Card -->
                    <div class="absolute -left-8 bottom-20 hidden xl:flex items-center gap-3 bg-white p-4 rounded-xl shadow-card border border-slate-100">

                        <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-shield-check text-emerald-600 text-lg"></i>
                        </div>

                        <div>
                            <p class="text-[11px] font-bold text-slate-800">
                                Pengelolaan Terstruktur
                            </p>

                            <p class="text-[10px] text-slate-400">
                                Satu sistem inventaris
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- ========================================== -->
    <!-- FEATURES SECTION -->
    <!-- ========================================== -->

    <section id="fasilitas" class="py-24 bg-slate-50">

        <div class="max-w-7xl mx-auto px-5 lg:px-8">

            <!-- Section Heading -->
            <div class="max-w-2xl mx-auto text-center mb-16">

                <span class="inline-block text-blue-600 text-xs font-extrabold tracking-[2px] uppercase mb-4">
                    Fitur Sistem
                </span>

                <h2 class="text-3xl lg:text-4xl font-extrabold text-navy-950 leading-tight mb-5">
                    Pengelolaan Inventaris dalam Satu Sistem
                </h2>

                <p class="text-sm lg:text-base text-slate-500 leading-7">
                    Mendukung pengelolaan aset sekolah melalui pencatatan
                    yang terstruktur, pemantauan kondisi, dan dokumentasi
                    inventaris yang lebih mudah.
                </p>

            </div>


            <!-- Features Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">


                <!-- Feature 1 -->
                <div class="feature-card bg-white rounded-2xl border border-slate-200 p-8">

                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mb-7">
                        <i class="fa-solid fa-clipboard-list text-2xl text-blue-600"></i>
                    </div>

                    <span class="text-[10px] font-extrabold text-blue-600 tracking-[1.5px] uppercase">
                        01 / Pencatatan
                    </span>

                    <h3 class="text-xl font-extrabold text-navy-950 mt-3 mb-4">
                        Pencatatan Aset Terstruktur
                    </h3>

                    <p class="text-sm text-slate-500 leading-7 mb-7">
                        Catat informasi barang secara terorganisir,
                        mulai dari kode inventaris, kategori, lokasi,
                        jumlah, hingga kondisi barang.
                    </p>

                    <div class="flex items-center gap-2 text-xs font-bold text-blue-600">
                        <i class="fa-solid fa-check-circle"></i>
                        Data inventaris terpusat
                    </div>

                </div>


                <!-- Feature 2 -->
                <div class="feature-card bg-white rounded-2xl border border-slate-200 p-8">

                    <div class="absolute -right-12 -top-12 w-40 h-40 bg-dark-500/10 rounded-full blur-2xl"></div>

                    <div class="relative z-10">

                        <div class="w-14 h-14 bg-dark/10 rounded-2xl flex items-center justify-center mb-7">
                            <i class="fa-solid fa-qrcode text-2xl text-dark-400"></i>
                        </div>

                        <span class="text-[10px] font-extrabold text-blue-400 tracking-[1.5px] uppercase">
                            02 / Identifikasi
                        </span>

                        <h3 class="text-xl font-extrabold text-white mt-3 mb-4">
                            Identifikasi dengan QR Code
                        </h3>

                        <p class="text-sm text-slate-400 leading-7 mb-7">
                            Mendukung identifikasi barang dan lokasi
                            penyimpanan melalui QR Code untuk membantu
                            proses pencarian informasi inventaris.
                        </p>

                        <div class="flex items-center gap-2 text-xs font-bold text-blue-400">
                            <i class="fa-solid fa-check-circle"></i>
                            Identifikasi lebih praktis
                        </div>

                    </div>

                </div>


                <!-- Feature 3 -->
                <div class="feature-card bg-white rounded-2xl border border-slate-200 p-8">

                    <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center mb-7">
                        <i class="fa-solid fa-chart-column text-2xl text-emerald-600"></i>
                    </div>

                    <span class="text-[10px] font-extrabold text-emerald-600 tracking-[1.5px] uppercase">
                        03 / Monitoring
                    </span>

                    <h3 class="text-xl font-extrabold text-navy-950 mt-3 mb-4">
                        Laporan Kondisi Barang
                    </h3>

                    <p class="text-sm text-slate-500 leading-7 mb-7">
                        Pantau kondisi inventaris berdasarkan kategori
                        baik, rusak ringan, dan rusak berat sebagai
                        bahan evaluasi pengelolaan aset.
                    </p>

                    <div class="flex items-center gap-2 text-xs font-bold text-emerald-600">
                        <i class="fa-solid fa-check-circle"></i>
                        Informasi kondisi lebih jelas
                    </div>

                </div>


                <!-- Feature 4 -->
                <div class="feature-card bg-white rounded-2xl border border-slate-200 p-8">

                    <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center mb-7">
                        <i class="fa-solid fa-arrow-right-arrow-left text-2xl text-amber-600"></i>
                    </div>

                    <span class="text-[10px] font-extrabold text-amber-600 tracking-[1.5px] uppercase">
                        04 / Transaksi
                    </span>

                    <h3 class="text-xl font-extrabold text-navy-950 mt-3 mb-4">
                        Riwayat Barang Masuk & Keluar
                    </h3>

                    <p class="text-sm text-slate-500 leading-7 mb-7">
                        Dokumentasikan penambahan dan pengeluaran
                        inventaris agar perubahan data barang
                        dapat ditelusuri dengan lebih mudah.
                    </p>

                    <div class="flex items-center gap-2 text-xs font-bold text-amber-600">
                        <i class="fa-solid fa-check-circle"></i>
                        Riwayat transaksi tercatat
                    </div>

                </div>


                <!-- Feature 5 -->
                <div class="feature-card bg-white rounded-2xl border border-slate-200 p-8">

                    <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center mb-7">
                        <i class="fa-solid fa-warehouse text-2xl text-indigo-600"></i>
                    </div>

                    <span class="text-[10px] font-extrabold text-indigo-600 tracking-[1.5px] uppercase">
                        05 / Lokasi
                    </span>

                    <h3 class="text-xl font-extrabold text-navy-950 mt-3 mb-4">
                        Pengelolaan Lokasi Ruangan
                    </h3>

                    <p class="text-sm text-slate-500 leading-7 mb-7">
                        Kelompokkan inventaris berdasarkan ruangan,
                        laboratorium, dan lokasi penyimpanan
                        beserta penanggung jawabnya.
                    </p>

                    <div class="flex items-center gap-2 text-xs font-bold text-indigo-600">
                        <i class="fa-solid fa-check-circle"></i>
                        Lokasi aset lebih terorganisir
                    </div>

                </div>


                <!-- Feature 6 -->
                <div class="feature-card bg-white rounded-2xl border border-slate-200 p-8">

                    <div class="w-14 h-14 bg-rose-50 rounded-2xl flex items-center justify-center mb-7">
                        <i class="fa-solid fa-users-gear text-2xl text-rose-600"></i>
                    </div>

                    <span class="text-[10px] font-extrabold text-rose-600 tracking-[1.5px] uppercase">
                        06 / Pengguna
                    </span>

                    <h3 class="text-xl font-extrabold text-navy-950 mt-3 mb-4">
                        Hak Akses Pengguna
                    </h3>

                    <p class="text-sm text-slate-500 leading-7 mb-7">
                        Mendukung pembagian akses pengguna
                        Admin dan Petugas sesuai tanggung jawab
                        masing-masing dalam pengelolaan inventaris.
                    </p>

                    <div class="flex items-center gap-2 text-xs font-bold text-rose-600">
                        <i class="fa-solid fa-check-circle"></i>
                        Akses sesuai peran pengguna
                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- ========================================== -->
    <!-- FOOTER -->
    <!-- ========================================== -->

    <footer class="bg-slate-50 border-t border-slate-200">

        <div class="max-w-7xl mx-auto px-5 lg:px-8 pt-16 pb-8">

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10 mb-14">

                <!-- Brand -->
                <div class="lg:col-span-2">

                    <a href="#beranda" class="flex items-center gap-3 mb-5">

                        <div class="w-11 h-11 bg-navy-950 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-boxes-stacked text-white text-lg"></i>
                        </div>

                        <div>
                            <h3 class="font-extrabold text-lg text-navy-950">
                                SMAKNIS <span class="text-blue-600">Inventaris</span>
                            </h3>

                            <p class="text-[10px] font-bold tracking-[2px] text-slate-400 uppercase">
                                Asset Management System
                            </p>
                        </div>

                    </a>

                    <p class="text-sm text-slate-500 leading-7 max-w-md">
                        Sistem Informasi Inventaris SMAKNIS merupakan
                        aplikasi pengelolaan aset dan barang sekolah
                        yang dirancang untuk membantu pencatatan,
                        pemantauan, serta pengelolaan inventaris
                        secara lebih terstruktur.
                    </p>

                </div>


                <!-- Navigation -->
                <div>

                    <h4 class="text-sm font-extrabold text-navy-950 mb-5">
                        Navigasi
                    </h4>

                    <ul class="space-y-3 text-sm text-slate-500">

                        <li>
                            <a href="#beranda" class="hover:text-blue-600 transition">
                                Beranda
                            </a>
                        </li>

                        <li>
                            <a href="#fasilitas" class="hover:text-blue-600 transition">
                                Fasilitas Sistem
                            </a>
                        </li>

                        <li>
                            <a href="#inventaris" class="hover:text-blue-600 transition">
                                Data Inventaris
                            </a>
                        </li>

                        <li>
                            <a href="#laporan" class="hover:text-blue-600 transition">
                                Laporan
                            </a>
                        </li>

                    </ul>

                </div>


                <!-- Contact -->
                <div>

                    <h4 class="text-sm font-extrabold text-navy-950 mb-5">
                        Informasi
                    </h4>

                    <ul class="space-y-4 text-sm text-slate-500">

                        <li class="flex items-start gap-3">

                            <i class="fa-solid fa-school text-blue-600 mt-1"></i>

                            <span>
                                Sistem Informasi Inventaris
                                <br>
                                SMAKNIS
                            </span>

                        </li>

                        <li class="flex items-center gap-3">

                            <i class="fa-solid fa-envelope text-blue-600"></i>

                            <span>
                                Informasi Sekolah
                            </span>

                        </li>

                        <li class="flex items-center gap-3">

                            <i class="fa-solid fa-globe text-blue-600"></i>

                            <a href="{{ route('login') }}" class="hover:text-blue-600 transition">
                                Akses Aplikasi
                            </a>

                        </li>

                    </ul>

                </div>

            </div>


            <!-- Bottom Footer -->
            <div class="border-t border-slate-200 pt-7 flex flex-col md:flex-row justify-between items-center gap-4">

                <p class="text-xs text-slate-400 text-center md:text-left">
                    &copy; {{ date('Y') }} SMAKNIS Inventaris. Seluruh hak cipta dilindungi.
                </p>

                <div class="flex items-center gap-2 text-xs text-slate-400">

                    <span>
                        Dikembangkan untuk mendukung pengelolaan aset sekolah
                    </span>

                </div>

            </div>

        </div>

    </footer>


    <!-- ========================================== -->
    <!-- JAVASCRIPT -->
    <!-- ========================================== -->

    <script>

        const menuButton = document.getElementById('menuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        const menuIcon = document.getElementById('menuIcon');

        menuButton.addEventListener('click', function () {

            const isHidden = mobileMenu.classList.toggle('hidden');

            menuIcon.classList.toggle('fa-bars', isHidden);
            menuIcon.classList.toggle('fa-xmark', !isHidden);

            menuButton.setAttribute('aria-expanded', String(!isHidden));

        });


        // Tutup menu setelah link diklik
        document.querySelectorAll('#mobileMenu a').forEach(function (link) {

            link.addEventListener('click', function () {

                mobileMenu.classList.add('hidden');

                menuIcon.classList.remove('fa-xmark');
                menuIcon.classList.add('fa-bars');

                menuButton.setAttribute('aria-expanded', 'false');

            });

        });

    </script>

</body>
</html>