<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - UniSafe</title>

    {{-- CSRF token untuk fetch --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/output.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Exo 2', sans-serif;
        }

        body, div, span, h1, h2, h3, h4, h5, h6,
        p, a, button, input, label, textarea, select {
            font-family: 'Exo 2', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 flex justify-center items-center min-h-screen py-8">

    <div class="w-full max-w-md text-center px-4 sm:px-6 py-8 sm:py-12">

        <!-- LOGO -->
        <div class="mb-8">
            <img src="{{ asset('assets/img/logo.png') }}" alt="UniSafe Logo" class="w-40 sm:w-48 mx-auto mb-4">
        </div>

        <!-- REGISTER FORM -->
        <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Buat Akun</h2>
            <p class="text-gray-500 text-sm mb-6">
                Daftar untuk mulai menggunakan UniSafe.<br>
                <span class="text-xs text-gray-400">
                    (Saat ini formulir ini mendaftarkan akun <strong>mahasiswa</strong> berdasarkan NIM)
                </span>
            </p>

            <form id="registerForm" class="space-y-4">

                {{-- Nama (opsional, hanya untuk tampilan; backend saat ini pakai NIM sebagai name) --}}
                <div class="text-left">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" id="registerName" placeholder="Masukkan nama lengkap"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                </div>

                {{-- NIM (WAJIB, sesuai controller) --}}
                <div class="text-left">
                    <label class="block text-sm font-medium text-gray-700 mb-2">NIM</label>
                    <input type="text" id="registerNIM" required placeholder="Masukkan NIM"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                </div>

                {{-- Password & Konfirmasi (WAJIB, sesuai controller: password + password_confirmation) --}}
                <div class="text-left">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" id="registerPassword" required placeholder="Buat password" minlength="6"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                    <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter</p>
                </div>

                <div class="text-left">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                    <input type="password" id="confirmPassword" required placeholder="Konfirmasi password"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                </div>

                <div class="text-left">
                    <label class="flex items-start">
                        <input type="checkbox" required
                               class="mr-2 mt-1 rounded text-amber-500 focus:ring-amber-500">
                        <span class="text-sm text-gray-600">
                            Saya menyetujui Syarat dan Ketentuan serta Kebijakan Privasi
                        </span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-lg transition shadow-md hover:shadow-lg transform hover:scale-105">
                    Buat Akun
                </button>
            </form>

            <div id="errorMessage"
                 class="hidden mt-4 p-3 bg-red-100 text-red-700 rounded-lg text-sm"></div>
            <div id="successMessage"
                 class="hidden mt-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm"></div>
        </div>

        <p class="text-gray-500 text-sm mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}"
               class="text-amber-600 font-semibold hover:text-amber-700">
                Login
            </a>
        </p>
    </div>

    <script>
        const csrfToken     = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const registerUrl   = "{{ url('/register') }}";       // endpoint dari AuthController@register
        const loginPageUrl  = "{{ route('login') }}";    // halaman login (GET)

        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const name             = document.getElementById('registerName').value;
            const nim              = document.getElementById('registerNIM').value;
            const password         = document.getElementById('registerPassword').value;
            const confirmPassword  = document.getElementById('confirmPassword').value;

            const errorDiv   = document.getElementById('errorMessage');
            const successDiv = document.getElementById('successMessage');

            errorDiv.classList.add('hidden');
            successDiv.classList.add('hidden');

            // Validasi password cocok
            if (password !== confirmPassword) {
                errorDiv.textContent = 'Password tidak cocok!';
                errorDiv.classList.remove('hidden');
                return;
            }

            try {
                const response = await fetch(registerUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        name: name,
                        nim: nim,
                        password: password,
                        password_confirmation: confirmPassword
                    })
                });

                if (!response.ok) {
                    let msg = 'Registrasi gagal. Periksa kembali data yang diisi.';
                    try {
                        const errorData = await response.json();
                        if (errorData.message) {
                            msg = errorData.message;
                        } else if (errorData.errors) {
                            // Tampilkan pesan validasi pertama
                            const firstKey = Object.keys(errorData.errors)[0];
                            msg = errorData.errors[firstKey][0];
                        }
                    } catch (_) {}

                    errorDiv.textContent = msg;
                    errorDiv.classList.remove('hidden');
                    return;
                }

                const data = await response.json();

                // Simpan token dan info user (kalau mau langsung pakai)
                localStorage.setItem('authToken', data.token);
                localStorage.setItem('userNim', data.user.nim);
                localStorage.setItem('userRole', data.user.role);
                localStorage.setItem('userId',  data.user.id);

                successDiv.textContent = 'Akun berhasil dibuat! Mengalihkan ke halaman login...';
                successDiv.classList.remove('hidden');

                setTimeout(() => {
                    window.location.href = loginPageUrl;
                }, 1500);

            } catch (error) {
                console.error(error);
                errorDiv.textContent = 'Terjadi kesalahan koneksi. Coba beberapa saat lagi.';
                errorDiv.classList.remove('hidden');
            }
        });
    </script>

</body>
</html>
