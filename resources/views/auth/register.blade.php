@extends('layouts.app')

@section('title', 'Daftar - Smart Mu Batam')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden">
        
        <!-- Header -->
        <div class="bg-green-700 py-8 text-center">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                <i class="fas fa-user-plus text-green-700 text-4xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-white">Daftarkan Akun</h2>
            <p class="text-green-200 text-sm mt-1">Buat akun baru Anda</p>
        </div>

        <!-- Form Registrasi -->
        <div class="p-8">
            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-4 rounded text-sm">
                    <ul class="list-disc pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-envelope mr-2 text-green-600"></i> Alamat Email
                    </label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                           placeholder="contoh@email.com">
                </div>

                <!-- Nama Lengkap -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-user mr-2 text-green-600"></i> Nama Lengkap
                    </label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                           placeholder="Nama lengkap Anda">
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-lock mr-2 text-green-600"></i> Buat Kata Sandi
                    </label>
                    <input type="password" 
                           name="password" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                           placeholder="Minimal 8 karakter">
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-lock mr-2 text-green-600"></i> Konfirmasi Kata Sandi
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                           placeholder="Ulangi kata sandi">
                </div>

                <!-- Tombol Registrasi -->
                <button type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white font-bold py-3 px-4 rounded-lg transition duration-300 ease-in-out transform hover:scale-[1.02] shadow-md">
                    <i class="fas fa-user-plus mr-2"></i> Registrasi
                </button>

                <!-- Link ke Login -->
                <div class="text-center mt-6">
                    <p class="text-gray-600">
                        Sudah Punya Akun?
                        <a href="{{ route('login') }}" class="text-green-700 font-semibold hover:text-green-800 hover:underline">
                            Login
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 px-8 py-4 text-center border-t border-gray-200">
            <p class="text-gray-500 text-xs">
                &copy; 2025 Smart Mu Batam - All Rights Reserved
            </p>
        </div>
    </div>
</div>
@endsection