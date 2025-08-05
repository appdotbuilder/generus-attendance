<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aplikasi Kehadiran Generus')</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #7c3aed 50%, #3730a3 100%);
        }
        
        .header-gradient {
            background: linear-gradient(90deg, #1e40af 0%, #7c2d12 100%);
        }
        
        .footer-gradient {
            background: linear-gradient(90deg, #374151 0%, #111827 100%);
        }
        
        .modal-backdrop {
            backdrop-filter: blur(8px);
        }
        
        .card-hover:hover {
            transform: scale(1.02);
            transition: all 0.3s ease;
        }
        
        .clock-display {
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body class="min-h-screen gradient-bg">
    @yield('content')
    
    <script>
        // Real-time clock functionality
        function updateClock() {
            const now = new Date();
            
            // Update time displays
            const timeElements = document.querySelectorAll('.current-time');
            timeElements.forEach(element => {
                element.textContent = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                });
            });
            
            // Update date displays
            const dateElements = document.querySelectorAll('.current-date');
            dateElements.forEach(element => {
                element.textContent = now.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            });
        }
        
        // Update clock immediately and then every second
        updateClock();
        setInterval(updateClock, 1000);
        
        // Modal functionality
        function showModal(loginType) {
            const modal = document.getElementById('loginModal');
            const modalTitle = document.getElementById('modalTitle');
            const usernameLabel = document.getElementById('usernameLabel');
            const passwordLabel = document.getElementById('passwordLabel');
            const usernamePlaceholder = document.getElementById('username');
            const passwordPlaceholder = document.getElementById('password');
            const loginTypeInput = document.getElementById('loginType');
            
            if (loginType === 'guru') {
                modalTitle.textContent = 'Login 👨‍🏫 Guru Pengajar';
                usernameLabel.textContent = 'Username (contoh: guru0001)';
                passwordLabel.textContent = 'Password';
                usernamePlaceholder.placeholder = 'Masukkan username';
                passwordPlaceholder.placeholder = 'Masukkan password';
            } else {
                modalTitle.textContent = 'Login 👑 Koordinator';
                usernameLabel.textContent = 'Nama Lengkap';
                passwordLabel.textContent = 'Kode Akses';
                usernamePlaceholder.placeholder = 'Masukkan nama lengkap';
                passwordPlaceholder.placeholder = 'Masukkan kode akses';
            }
            
            loginTypeInput.value = loginType;
            
            // Clear form
            document.getElementById('loginForm').reset();
            
            // Clear error message
            const errorDiv = document.getElementById('errorMessage');
            if (errorDiv) {
                errorDiv.style.display = 'none';
            }
            
            modal.classList.remove('hidden');
        }
        
        function hideModal() {
            document.getElementById('loginModal').classList.add('hidden');
        }
        
        // Auto-hide success/error messages
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-auto-hide');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 3000);
    </script>
    
    @yield('scripts')
</body>
</html>