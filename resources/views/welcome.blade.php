@extends('layouts.app')

@section('title', 'Aplikasi Kehadiran Generus - Beranda')

@section('content')
<div class="min-h-screen gradient-bg">
    <!-- Header -->
    <header class="header-gradient shadow-2xl">
        <div class="container mx-auto px-4 py-6">
            <div class="text-center">
                <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                    📚 Aplikasi Kehadiran Generus
                </h1>
                <div class="flex flex-col md:flex-row justify-center items-center space-y-2 md:space-y-0 md:space-x-8 text-white">
                    <p class="text-lg">Pra-Remaja | Situbondo Kota | 2025</p>
                    <div class="bg-white/20 px-4 py-2 rounded-lg backdrop-blur-sm">
                        <p class="clock-display text-xl current-time">--:--:--</p>
                    </div>
                </div>
                <p class="text-blue-200 mt-2 current-date">Loading...</p>
            </div>
        </div>
    </header>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="container mx-auto px-4 pt-4">
            <div class="bg-green-500 text-white px-6 py-3 rounded-lg alert-auto-hide">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mx-auto px-4 pt-4">
            <div class="bg-red-500 text-white px-6 py-3 rounded-lg alert-auto-hide">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                    🎯 Sistem Manajemen Kehadiran
                </h2>
                <p class="text-xl text-blue-200 mb-8 max-w-2xl mx-auto">
                    Platform digital untuk mengelola kehadiran, laporan KBM, dan data lengkap 
                    generasi Pra-Remaja di Situbondo Kota tahun 2025.
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <div class="text-4xl mb-4">📊</div>
                    <h3 class="text-xl font-bold text-white mb-2">Laporan KBM</h3>
                    <p class="text-blue-200">Kelola dan pantau laporan Kegiatan Belajar Mengajar</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <div class="text-4xl mb-4">📈</div>
                    <h3 class="text-xl font-bold text-white mb-2">Rekapan Laporan</h3>
                    <p class="text-blue-200">Analisis dan ringkasan data kehadiran</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <div class="text-4xl mb-4">👥</div>
                    <h3 class="text-xl font-bold text-white mb-2">Data Lengkap Generus</h3>
                    <p class="text-blue-200">Database komprehensif peserta didik</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <div class="text-4xl mb-4">📚</div>
                    <h3 class="text-xl font-bold text-white mb-2">Info Materi</h3>
                    <p class="text-blue-200">Akses mudah ke materi pembelajaran</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <div class="text-4xl mb-4">🆔</div>
                    <h3 class="text-xl font-bold text-white mb-2">Kartu Identitas</h3>
                    <p class="text-blue-200">Kartu identitas digital untuk setiap generus</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <div class="text-4xl mb-4">⏰</div>
                    <h3 class="text-xl font-bold text-white mb-2">Real-time</h3>
                    <p class="text-blue-200">Pemantauan kehadiran secara langsung</p>
                </div>
            </div>

            <!-- Login Buttons -->
            <div class="text-center">
                <h3 class="text-2xl font-bold text-white mb-8">Pilih Jenis Akses</h3>
                <div class="flex flex-col md:flex-row gap-6 justify-center max-w-2xl mx-auto">
                    <button
                        onclick="showModal('guru')"
                        class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-8 py-6 text-lg font-bold rounded-xl shadow-lg transform hover:scale-105 transition-all duration-200"
                    >
                        👨‍🏫 Guru Pengajar
                    </button>
                    <button
                        onclick="showModal('koordinator')"
                        class="bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white px-8 py-6 text-lg font-bold rounded-xl shadow-lg transform hover:scale-105 transition-all duration-200"
                    >
                        👑 Koordinator
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-gradient py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="text-gray-300">
                © 2025 Aplikasi Kehadiran Generus - Situbondo Kota. Semua hak dilindungi.
            </p>
        </div>
    </footer>

    <!-- Login Modal -->
    <div id="loginModal" class="fixed inset-0 bg-black/50 modal-backdrop flex items-center justify-center z-50 p-4 hidden">
        <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
            <h3 id="modalTitle" class="text-2xl font-bold text-gray-800 mb-6 text-center">
                Login
            </h3>
            
            @if($errors->any())
                <div id="errorMessage" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    @foreach($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif

            <form id="loginForm" action="{{ route('attendance.store') }}" method="POST">
                @csrf
                <input type="hidden" id="loginType" name="login_type" value="">
                
                <div class="space-y-4">
                    <div>
                        <label id="usernameLabel" class="block text-gray-700 font-medium mb-2">
                            Username
                        </label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Masukkan username"
                            required
                        />
                    </div>
                    <div>
                        <label id="passwordLabel" class="block text-gray-700 font-medium mb-2">
                            Password
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Masukkan password"
                            required
                        />
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button
                        type="button"
                        onclick="hideModal()"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 rounded-lg font-medium"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium"
                    >
                        Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
<script>
    // Show modal if there are validation errors
    document.addEventListener('DOMContentLoaded', function() {
        const loginType = '{{ old('login_type') }}';
        if (loginType) {
            showModal(loginType);
        }
    });
</script>
@endif
@endsection