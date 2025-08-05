@extends('layouts.app')

@section('title', 'Dashboard - Aplikasi Kehadiran Generus')

@section('content')
<div class="min-h-screen gradient-bg">
    <!-- Header -->
    <header class="header-gradient shadow-2xl">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">
                        📚 Dashboard {{ $currentUser['role'] === 'guru' ? 'Guru Pengajar' : 'Koordinator' }}
                    </h1>
                    <p class="text-blue-200">
                        Selamat datang, <span class="font-semibold text-white">{{ $currentUser['name'] }}</span>
                    </p>
                </div>
                <div class="flex flex-col items-center space-y-2">
                    <div class="bg-white/20 px-4 py-2 rounded-lg backdrop-blur-sm">
                        <p class="clock-display text-xl text-white current-time">--:--:--</p>
                    </div>
                    <p class="text-blue-200 text-sm current-date">Loading...</p>
                    <form method="POST" action="{{ route('attendance.destroy', 1) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200"
                        >
                            🚪 Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Success Messages -->
    @if(session('success'))
        <div class="container mx-auto px-4 pt-4">
            <div class="bg-green-500 text-white px-6 py-3 rounded-lg alert-auto-hide">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- Main Dashboard -->
    <main class="container mx-auto px-4 py-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-white mb-2">
                🎯 Menu Utama
            </h2>
            <p class="text-blue-200">
                Pilih menu yang ingin Anda akses untuk mengelola data kehadiran dan pembelajaran.
            </p>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $dashboardCards = [
                    [
                        'title' => 'Laporan KBM',
                        'icon' => '📊',
                        'description' => 'Kelola laporan Kegiatan Belajar Mengajar',
                        'color' => 'from-blue-600 to-blue-700',
                        'url' => '#'
                    ],
                    [
                        'title' => 'Rekapan Laporan',
                        'icon' => '📈',
                        'description' => 'Lihat ringkasan dan analisis data',
                        'color' => 'from-green-600 to-green-700',
                        'url' => '#'
                    ],
                    [
                        'title' => 'Data Lengkap Generus',
                        'icon' => '👥',
                        'description' => 'Database peserta didik lengkap',
                        'color' => 'from-purple-600 to-purple-700',
                        'url' => '#'
                    ],
                    [
                        'title' => 'Info Materi',
                        'icon' => '📚',
                        'description' => 'Akses materi pembelajaran',
                        'color' => 'from-orange-600 to-orange-700',
                        'url' => '#'
                    ],
                    [
                        'title' => 'Kartu Identitas Generus',
                        'icon' => '🆔',
                        'description' => 'Kartu identitas digital',
                        'color' => 'from-red-600 to-red-700',
                        'url' => '#'
                    ],
                    [
                        'title' => 'Pengaturan',
                        'icon' => '⚙️',
                        'description' => 'Konfigurasi sistem',
                        'color' => 'from-gray-600 to-gray-700',
                        'url' => '#'
                    ]
                ];
            @endphp

            @foreach($dashboardCards as $card)
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hover:bg-white/15 transition-all duration-300 group card-hover">
                    <div class="text-center">
                        <div class="text-5xl mb-4 group-hover:scale-110 transition-transform duration-300">
                            {{ $card['icon'] }}
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">
                            {{ $card['title'] }}
                        </h3>
                        <p class="text-blue-200 mb-6 text-sm">
                            {{ $card['description'] }}
                        </p>
                        <a
                            href="{{ $card['url'] }}"
                            class="w-full bg-gradient-to-r {{ $card['color'] }} hover:opacity-90 text-white py-3 px-6 rounded-xl font-medium shadow-lg transform hover:scale-105 transition-all duration-200 inline-block"
                        >
                            🔓 Buka
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Quick Stats -->
        <div class="mt-12 grid md:grid-cols-4 gap-4">
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center border border-white/20">
                <div class="text-2xl font-bold text-white">125</div>
                <div class="text-blue-200 text-sm">Total Generus</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center border border-white/20">
                <div class="text-2xl font-bold text-white">98%</div>
                <div class="text-blue-200 text-sm">Kehadiran Hari Ini</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center border border-white/20">
                <div class="text-2xl font-bold text-white">24</div>
                <div class="text-blue-200 text-sm">Laporan KBM</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center border border-white/20">
                <div class="text-2xl font-bold text-white">5</div>
                <div class="text-blue-200 text-sm">Materi Aktif</div>
            </div>
        </div>

        <!-- Role-specific Content -->
        @if($currentUser['role'] === 'koordinator')
            <div class="mt-12">
                <h3 class="text-2xl font-bold text-white mb-6">
                    👑 Menu Khusus Koordinator
                </h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-yellow-500/10 backdrop-blur-sm rounded-xl p-6 border border-yellow-400/20">
                        <div class="text-4xl mb-4">📋</div>
                        <h4 class="text-xl font-bold text-white mb-2">Laporan Keseluruhan</h4>
                        <p class="text-yellow-200 mb-4">Akses semua laporan dan statistik sistem</p>
                        <button class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg">
                            📊 Lihat Laporan
                        </button>
                    </div>
                    <div class="bg-purple-500/10 backdrop-blur-sm rounded-xl p-6 border border-purple-400/20">
                        <div class="text-4xl mb-4">👨‍🏫</div>
                        <h4 class="text-xl font-bold text-white mb-2">Manajemen Guru</h4>
                        <p class="text-purple-200 mb-4">Kelola akun dan aktivitas guru pengajar</p>
                        <button class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg">
                            👥 Kelola Guru
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="footer-gradient py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="text-gray-300">
                © 2025 Aplikasi Kehadiran Generus - Situbondo Kota. Semua hak dilindungi.
            </p>
        </div>
    </footer>
</div>
@endsection