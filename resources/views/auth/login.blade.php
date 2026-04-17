@extends('layouts.app')

@section('title', 'Login - Smart Mu Batam')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden">
        
        <!-- Header -->
        <div class="bg-blue-700 py-8 text-center">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                <i class="fas fa-mosque text-blue-700 text-4xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-white">Masukan Akun</h2>
            <p class="text-blue-200 text-sm mt-1">Sistem Informasi Manajemen</p>
        </div>

        <!-- Form Login -->
        <div class="p-8">
            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-4 rounded text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-envelope mr-2 text-blue-600"></i> Alamat Email
                    </label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="contoh@email.com">
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-lock mr-2 text-blue-600"></i> Kata Sandi
                    </label>
                    <input type="password" 
                           name="password" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="••••••••">
                </div>

                <!-- Remember Me & Lupa Password -->
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" 
                               name="remember" 
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <span class="ml-2 text-sm text-gray-600">Ingat Aku</span>
                    </label>
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-800 hover:underline">
                        Lupa Password?
                    </a>
                </div>

                <!-- Tombol Login -->
                <button type="submit"
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-4 rounded-lg transition duration-300 ease-in-out transform hover:scale-[1.02] shadow-md">
                    <i class="fas fa-sign-in-alt mr-2"></i> Login
                </button>

                <!-- Link ke Registrasi -->
                <div class="text-center mt-6">
                    <p class="text-gray-600">
                        Belum Punya Akun?
                        <a href="{{ route('register') }}" class="text-blue-700 font-semibold hover:text-blue-800 hover:underline">
                            Daftar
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