<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - UMKM Platform</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen flex items-center justify-center px-4 py-12">

  <div class="w-full max-w-md">
    <!-- Logo/Header Section -->
    <div class="text-center mb-8">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-full mb-4 shadow-lg">
        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
      </div>
      <h1 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang</h1>
      <p class="text-gray-600">Masuk ke akun UMKM Anda</p>
    </div>

    <!-- Main Login Card -->
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden">

      {{-- ERROR MESSAGES (otomatis muncul kalau ada error) --}}
      @if ($errors->any())
        <div class="mx-6 mt-6 p-4 rounded-lg bg-red-50 border border-red-200">
          <div class="flex items-start">
            <svg class="w-5 h-5 text-red-600 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div class="flex-1">
              <h3 class="text-sm font-semibold text-red-800 mb-1">Login Gagal</h3>
              <ul class="text-sm text-red-700 space-y-1 list-disc pl-4">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
      @endif

      <!-- Login Form -->
      <form id="loginForm" method="POST" action="{{ route('login') }}" class="p-6 space-y-5">
        @csrf

        <!-- Email Field -->
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
              </svg>
            </div>

            <input id="email" type="email" name="email"
                   value="{{ old('email') }}"
                   required autofocus
                   class="w-full pl-10 pr-4 py-3 border rounded-lg text-gray-900 placeholder-gray-400 outline-none transition-all
                          focus:ring-2 focus:ring-blue-500 focus:border-transparent
                          @error('email') border-red-300 focus:ring-red-500 @else border-gray-300 @enderror"
                   placeholder="youraccount@gmail.com">
          </div>

          @error('email')
            <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
          @enderror
        </div>

        <!-- Password Field -->
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
              </svg>
            </div>

            <input id="password" type="password" name="password" required
                   class="w-full pl-10 pr-12 py-3 border rounded-lg text-gray-900 placeholder-gray-400 outline-none transition-all
                          focus:ring-2 focus:ring-blue-500 focus:border-transparent
                          @error('password') border-red-300 focus:ring-red-500 @else border-gray-300 @enderror"
                   placeholder="Masukkan password">

            <button type="button" id="togglePassword"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none transition-colors"
                    aria-label="Tampilkan atau sembunyikan password">
              <svg id="eyeSlash" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
              </svg>
              <svg id="eyeOpen" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
              </svg>
            </button>
          </div>

          @error('password')
            <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
          @enderror
        </div>

        <!-- Forgot Password Link -->
        <div class="text-right">
          <a href="{{ route('qr.forgot.form') }}"
             class="text-sm text-blue-600 hover:text-blue-700 hover:underline font-medium transition-colors">
            Lupa Password?
          </a>
        </div>

        <!-- Submit Button -->
        <button id="submitBtn" type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center space-x-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
          </svg>
          <span>MASUK</span>
        </button>
      </form>

      <!-- Divider -->
      <div class="relative px-6 pb-5">
        <div class="absolute inset-0 flex items-center px-6">
          <div class="w-full border-t border-gray-200"></div>
        </div>
        <div class="relative flex justify-center text-sm">
          <span class="px-4 bg-white text-gray-500">atau</span>
        </div>
      </div>

      <!-- QR Code Login Button -->
      <div class="px-6 pb-6">
        <a href="{{ route('qr.forgot') }}"
           class="w-full flex items-center justify-center space-x-3 border-2 border-gray-300 rounded-lg py-3 text-gray-700 hover:bg-gray-50 hover:border-gray-400 transition-all duration-200 group">
          <svg class="h-6 w-6 text-gray-600 group-hover:text-gray-700 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="3" height="3" rx="0.5"/>
            <rect x="18" y="14" width="3" height="3" rx="0.5"/>
            <rect x="14" y="18" width="3" height="3" rx="0.5"/>
            <rect x="18" y="18" width="3" height="3" rx="0.5"/>
          </svg>
          <span class="font-medium">Scan QR Code Anda</span>
        </a>
      </div>

      <!-- Footer -->
      <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        <div class="text-center text-sm">
          <span class="text-gray-600">Belum punya akun?</span>
          <a href="{{ route('register') }}"
             class="ml-2 text-blue-600 hover:text-blue-700 font-medium hover:underline transition-colors">
            Daftar Sekarang
          </a>
        </div>
      </div>
    </div>

    <!-- Trust Indicators -->
    <div class="mt-6 text-center">
      <div class="flex items-center justify-center space-x-6 text-xs text-gray-500">
        <div class="flex items-center space-x-1">
          <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
          </svg>
          <span>Koneksi Aman</span>
        </div>
        <div class="flex items-center space-x-1">
          <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <span>Data Terenkripsi</span>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Toggle password visibility
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('togglePassword');
    const eyeSlashIcon = document.getElementById('eyeSlash');
    const eyeOpenIcon = document.getElementById('eyeOpen');

    toggleButton?.addEventListener('click', () => {
      const isPassword = passwordInput.type === 'password';
      passwordInput.type = isPassword ? 'text' : 'password';
      eyeSlashIcon.classList.toggle('hidden', isPassword);
      eyeOpenIcon.classList.toggle('hidden', !isPassword);
    });

    // Auto-focus email field on page load
    document.addEventListener('DOMContentLoaded', () => {
      document.getElementById('email')?.focus();
    });

    // Loading state (jangan bikin "diam" kalau validasi gagal di server)
    const form = document.getElementById('loginForm');
    form?.addEventListener('submit', () => {
      const email = document.getElementById('email')?.value?.trim();
      const pass  = document.getElementById('password')?.value?.trim();
      if (!email || !pass) return;

      const submitButton = document.getElementById('submitBtn');
      if (!submitButton) return;

      submitButton.disabled = true;
      submitButton.innerHTML = `
        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span>Memproses...</span>
      `;
    });
  </script>
</body>
</html>
