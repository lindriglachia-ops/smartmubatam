<nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <i class="fas fa-mosque text-blue-700 text-2xl mr-2"></i>
                <span class="font-bold text-xl text-gray-800">Smart Mu Batam</span>
            </div>
            
            <!-- Menu -->
            <div class="hidden md:flex space-x-6">
                <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-700 transition">
                    <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                </a>
            </div>
            
            <!-- User Menu -->
            <div class="flex items-center space-x-3">
                <span class="text-sm text-gray-600">
                    <i class="fas fa-user-circle mr-1"></i> 
                    {{ Auth::user()->name }}
                    <span class="text-xs text-blue-600 ml-1">({{ ucfirst(Auth::user()->role ?? 'user') }})</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-sm transition">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>