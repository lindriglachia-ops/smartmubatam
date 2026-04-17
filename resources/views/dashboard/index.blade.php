@extends('layouts.app')

@section('title', 'Dashboard - Smart Mu Batam')

@section('content')
<div class="py-8 px-4">
    <div class="max-w-4xl mx-auto">
        
        <!-- Card Selamat Datang -->
        <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-600 to-green-700 py-6 px-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Selamat Datang!</h1>
                        <p class="text-green-100 mt-1">Anda berhasil login ke sistem Smart Mu Batam</p>
                    </div>
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-3xl"></i>
                    </div>
                </div>
            </div>
            
            <!-- Body -->
            <div class="p-8">
                <!-- Informasi User -->
                <div class="bg-blue-50 rounded-lg p-4 mb-6">
                    <div class="flex items-center mb-3">
                        <i class="fas fa-user-circle text-blue-600 text-xl mr-2"></i>
                        <span class="font-semibold text-gray-700">Informasi Akun:</span>
                    </div>
                    <p class="text-gray-800 mb-2">
                        <i class="fas fa-user mr-2 text-gray-500"></i> 
                        <strong>{{ $user->name ?? 'User' }}</strong>
                    </p>
                    <p class="text-gray-800">
                        <i class="fas fa-envelope mr-2 text-gray-500"></i> 
                        {{ $user->email ?? 'email@example.com' }}
                    </p>
                    <p class="text-gray-800 mt-2">
                        <i class="fas fa-tag mr-2 text-gray-500"></i> 
                        Role: <span class="font-semibold text-blue-600">{{ ucfirst($role ?? 'user') }}</span>
                    </p>
                </div>
                
                <!-- Tombol Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </div>
            
        </div>
        
    </div>
</div>
@endsection