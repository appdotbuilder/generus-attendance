import React, { useState, useEffect } from 'react';
import { Button } from '@/components/ui/button';

interface User {
    name: string;
    role: 'guru' | 'koordinator';
}

export default function Welcome() {
    const [currentUser, setCurrentUser] = useState<User | null>(null);
    const [showModal, setShowModal] = useState(false);
    const [loginType, setLoginType] = useState<'guru' | 'koordinator'>('guru');
    const [username, setUsername] = useState('');
    const [password, setPassword] = useState('');
    const [currentTime, setCurrentTime] = useState(new Date());
    const [error, setError] = useState('');

    // Update clock every second
    useEffect(() => {
        const timer = setInterval(() => {
            setCurrentTime(new Date());
        }, 1000);

        return () => clearInterval(timer);
    }, []);

    const formatTime = (date: Date) => {
        return date.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
    };

    const formatDate = (date: Date) => {
        return date.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    };

    const handleLogin = (type: 'guru' | 'koordinator') => {
        setLoginType(type);
        setShowModal(true);
        setUsername('');
        setPassword('');
        setError('');
    };

    const handleSubmitLogin = () => {
        let isValid = false;
        let userName = '';

        if (loginType === 'guru') {
            // Check guru patterns: guru00xx with password guru1234567890
            if (username.match(/^guru00\d{2}$/) && password === 'guru1234567890') {
                isValid = true;
                userName = username;
            }
        } else if (loginType === 'koordinator') {
            // Check specific coordinator credentials
            if ((username === 'Ahmad Faqih Fajrin' && password === 'Ahfin2615039798') ||
                (username.match(/^Koordinator \d{2}$/) && password === 'koord1234567890')) {
                isValid = true;
                userName = username;
            }
        }

        if (isValid) {
            setCurrentUser({ name: userName, role: loginType });
            setShowModal(false);
            setError('');
        } else {
            setError('Username atau password salah!');
        }
    };

    const handleLogout = () => {
        setCurrentUser(null);
    };

    if (currentUser) {
        return <Dashboard user={currentUser} onLogout={handleLogout} currentTime={currentTime} />;
    }

    return (
        <div className="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-indigo-900">
            {/* Header */}
            <header className="bg-gradient-to-r from-blue-800 to-purple-800 shadow-2xl">
                <div className="container mx-auto px-4 py-6">
                    <div className="text-center">
                        <h1 className="text-3xl md:text-4xl font-bold text-white mb-2">
                            📚 Aplikasi Kehadiran Generus
                        </h1>
                        <div className="flex flex-col md:flex-row justify-center items-center space-y-2 md:space-y-0 md:space-x-8 text-white">
                            <p className="text-lg">Pra-Remaja | Situbondo Kota | 2025</p>
                            <div className="bg-white/20 px-4 py-2 rounded-lg backdrop-blur-sm">
                                <p className="font-mono text-xl">{formatTime(currentTime)}</p>
                            </div>
                        </div>
                        <p className="text-blue-200 mt-2">{formatDate(currentTime)}</p>
                    </div>
                </div>
            </header>

            {/* Main Content */}
            <main className="container mx-auto px-4 py-12">
                <div className="max-w-4xl mx-auto">
                    <div className="text-center mb-12">
                        <h2 className="text-4xl md:text-5xl font-bold text-white mb-6">
                            🎯 Sistem Manajemen Kehadiran
                        </h2>
                        <p className="text-xl text-blue-200 mb-8 max-w-2xl mx-auto">
                            Platform digital untuk mengelola kehadiran, laporan KBM, dan data lengkap 
                            generasi Pra-Remaja di Situbondo Kota tahun 2025.
                        </p>
                    </div>

                    {/* Features Grid */}
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                        <div className="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                            <div className="text-4xl mb-4">📊</div>
                            <h3 className="text-xl font-bold text-white mb-2">Laporan KBM</h3>
                            <p className="text-blue-200">Kelola dan pantau laporan Kegiatan Belajar Mengajar</p>
                        </div>
                        <div className="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                            <div className="text-4xl mb-4">📈</div>
                            <h3 className="text-xl font-bold text-white mb-2">Rekapan Laporan</h3>
                            <p className="text-blue-200">Analisis dan ringkasan data kehadiran</p>
                        </div>
                        <div className="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                            <div className="text-4xl mb-4">👥</div>
                            <h3 className="text-xl font-bold text-white mb-2">Data Lengkap Generus</h3>
                            <p className="text-blue-200">Database komprehensif peserta didik</p>
                        </div>
                        <div className="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                            <div className="text-4xl mb-4">📚</div>
                            <h3 className="text-xl font-bold text-white mb-2">Info Materi</h3>
                            <p className="text-blue-200">Akses mudah ke materi pembelajaran</p>
                        </div>
                        <div className="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                            <div className="text-4xl mb-4">🆔</div>
                            <h3 className="text-xl font-bold text-white mb-2">Kartu Identitas</h3>
                            <p className="text-blue-200">Kartu identitas digital untuk setiap generus</p>
                        </div>
                        <div className="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                            <div className="text-4xl mb-4">⏰</div>
                            <h3 className="text-xl font-bold text-white mb-2">Real-time</h3>
                            <p className="text-blue-200">Pemantauan kehadiran secara langsung</p>
                        </div>
                    </div>

                    {/* Login Buttons */}
                    <div className="text-center">
                        <h3 className="text-2xl font-bold text-white mb-8">Pilih Jenis Akses</h3>
                        <div className="flex flex-col md:flex-row gap-6 justify-center max-w-2xl mx-auto">
                            <Button
                                onClick={() => handleLogin('guru')}
                                className="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-8 py-6 text-lg font-bold rounded-xl shadow-lg transform hover:scale-105 transition-all duration-200"
                            >
                                👨‍🏫 Guru Pengajar
                            </Button>
                            <Button
                                onClick={() => handleLogin('koordinator')}
                                className="bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white px-8 py-6 text-lg font-bold rounded-xl shadow-lg transform hover:scale-105 transition-all duration-200"
                            >
                                👑 Koordinator
                            </Button>
                        </div>
                    </div>
                </div>
            </main>

            {/* Footer */}
            <footer className="bg-gradient-to-r from-gray-800 to-gray-900 py-6 mt-12">
                <div className="container mx-auto px-4 text-center">
                    <p className="text-gray-300">
                        © 2025 Aplikasi Kehadiran Generus - Situbondo Kota. Semua hak dilindungi.
                    </p>
                </div>
            </footer>

            {/* Login Modal */}
            {showModal && (
                <div className="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
                    <div className="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
                        <h3 className="text-2xl font-bold text-gray-800 mb-6 text-center">
                            Login {loginType === 'guru' ? '👨‍🏫 Guru Pengajar' : '👑 Koordinator'}
                        </h3>
                        
                        {error && (
                            <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                {error}
                            </div>
                        )}

                        <div className="space-y-4">
                            <div>
                                <label className="block text-gray-700 font-medium mb-2">
                                    {loginType === 'guru' ? 'Username (contoh: guru0001)' : 'Nama Lengkap'}
                                </label>
                                <input
                                    type="text"
                                    value={username}
                                    onChange={(e) => setUsername(e.target.value)}
                                    className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder={loginType === 'guru' ? 'Masukkan username' : 'Masukkan nama lengkap'}
                                />
                            </div>
                            <div>
                                <label className="block text-gray-700 font-medium mb-2">
                                    {loginType === 'guru' ? 'Password' : 'Kode Akses'}
                                </label>
                                <input
                                    type="password"
                                    value={password}
                                    onChange={(e) => setPassword(e.target.value)}
                                    className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder={loginType === 'guru' ? 'Masukkan password' : 'Masukkan kode akses'}
                                />
                            </div>
                        </div>

                        <div className="flex gap-3 mt-6">
                            <Button
                                onClick={() => setShowModal(false)}
                                className="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 rounded-lg font-medium"
                            >
                                Batal
                            </Button>
                            <Button
                                onClick={handleSubmitLogin}
                                className="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium"
                            >
                                Masuk
                            </Button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}

interface DashboardProps {
    user: User;
    onLogout: () => void;
    currentTime: Date;
}

function Dashboard({ user, onLogout, currentTime }: DashboardProps) {
    const formatTime = (date: Date) => {
        return date.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
    };

    const formatDate = (date: Date) => {
        return date.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    };

    const dashboardCards = [
        {
            title: 'Laporan KBM',
            icon: '📊',
            description: 'Kelola laporan Kegiatan Belajar Mengajar',
            color: 'from-blue-600 to-blue-700'
        },
        {
            title: 'Rekapan Laporan',
            icon: '📈',
            description: 'Lihat ringkasan dan analisis data',
            color: 'from-green-600 to-green-700'
        },
        {
            title: 'Data Lengkap Generus',
            icon: '👥',
            description: 'Database peserta didik lengkap',
            color: 'from-purple-600 to-purple-700'
        },
        {
            title: 'Info Materi',
            icon: '📚',
            description: 'Akses materi pembelajaran',
            color: 'from-orange-600 to-orange-700'
        },
        {
            title: 'Kartu Identitas Generus',
            icon: '🆔',
            description: 'Kartu identitas digital',
            color: 'from-red-600 to-red-700'
        },
        {
            title: 'Pengaturan',
            icon: '⚙️',
            description: 'Konfigurasi sistem',
            color: 'from-gray-600 to-gray-700'
        }
    ];

    return (
        <div className="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-indigo-900">
            {/* Header */}
            <header className="bg-gradient-to-r from-blue-800 to-purple-800 shadow-2xl">
                <div className="container mx-auto px-4 py-6">
                    <div className="flex flex-col md:flex-row justify-between items-center">
                        <div className="text-center md:text-left mb-4 md:mb-0">
                            <h1 className="text-2xl md:text-3xl font-bold text-white mb-2">
                                📚 Dashboard {user.role === 'guru' ? 'Guru Pengajar' : 'Koordinator'}
                            </h1>
                            <p className="text-blue-200">
                                Selamat datang, <span className="font-semibold text-white">{user.name}</span>
                            </p>
                        </div>
                        <div className="flex flex-col items-center space-y-2">
                            <div className="bg-white/20 px-4 py-2 rounded-lg backdrop-blur-sm">
                                <p className="font-mono text-xl text-white">{formatTime(currentTime)}</p>
                            </div>
                            <p className="text-blue-200 text-sm">{formatDate(currentTime)}</p>
                            <Button
                                onClick={onLogout}
                                className="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm"
                            >
                                🚪 Keluar
                            </Button>
                        </div>
                    </div>
                </div>
            </header>

            {/* Main Dashboard */}
            <main className="container mx-auto px-4 py-8">
                <div className="mb-8">
                    <h2 className="text-3xl font-bold text-white mb-2">
                        🎯 Menu Utama
                    </h2>
                    <p className="text-blue-200">
                        Pilih menu yang ingin Anda akses untuk mengelola data kehadiran dan pembelajaran.
                    </p>
                </div>

                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {dashboardCards.map((card, index) => (
                        <div
                            key={index}
                            className="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hover:bg-white/15 transition-all duration-300 group"
                        >
                            <div className="text-center">
                                <div className="text-5xl mb-4 group-hover:scale-110 transition-transform duration-300">
                                    {card.icon}
                                </div>
                                <h3 className="text-xl font-bold text-white mb-3">
                                    {card.title}
                                </h3>
                                <p className="text-blue-200 mb-6 text-sm">
                                    {card.description}
                                </p>
                                <Button
                                    className={`w-full bg-gradient-to-r ${card.color} hover:opacity-90 text-white py-3 rounded-xl font-medium shadow-lg transform hover:scale-105 transition-all duration-200`}
                                >
                                    🔓 Buka
                                </Button>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Quick Stats */}
                <div className="mt-12 grid md:grid-cols-4 gap-4">
                    <div className="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center border border-white/20">
                        <div className="text-2xl font-bold text-white">125</div>
                        <div className="text-blue-200 text-sm">Total Generus</div>
                    </div>
                    <div className="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center border border-white/20">
                        <div className="text-2xl font-bold text-white">98%</div>
                        <div className="text-blue-200 text-sm">Kehadiran Hari Ini</div>
                    </div>
                    <div className="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center border border-white/20">
                        <div className="text-2xl font-bold text-white">24</div>
                        <div className="text-blue-200 text-sm">Laporan KBM</div>
                    </div>
                    <div className="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center border border-white/20">
                        <div className="text-2xl font-bold text-white">5</div>
                        <div className="text-blue-200 text-sm">Materi Aktif</div>
                    </div>
                </div>
            </main>

            {/* Footer */}
            <footer className="bg-gradient-to-r from-gray-800 to-gray-900 py-6 mt-12">
                <div className="container mx-auto px-4 text-center">
                    <p className="text-gray-300">
                        © 2025 Aplikasi Kehadiran Generus - Situbondo Kota. Semua hak dilindungi.
                    </p>
                </div>
            </footer>
        </div>
    );
}