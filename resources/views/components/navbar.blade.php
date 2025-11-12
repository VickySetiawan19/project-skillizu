{{-- File: resources/views/components/navbar.blade.php --}}
<!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white shadow-md">
        <nav class="container mx-auto px-20 py-4 flex justify-between items-center">
            <div class="flex items-center">
                <img 
                    src="{{ asset('images/logo.png') }}" 
                    alt="Logo Skillizu" 
                    class="w-8 h-8 mr-3"
                >
                <div class="text-2xl font-bold text-blue-900">
                    Skillizu
                </div>
            </div>
            
            <div class="hidden md:flex space-x-8">
                <a href="#home" class="nav-link font-bold text-gray-700 hover:text-blue-900">Home</a>
                <a href="#about" class="nav-link font-bold text-gray-700 hover:text-blue-900">About</a>
                <a href="#services" class="nav-link font-bold text-gray-700 hover:text-blue-900">Services</a>
                <a href="#portfolio" class="nav-link font-bold text-gray-700 hover:text-blue-900">Portfolio</a>
                <a href="#contact" class="nav-link font-bold text-gray-700 hover:text-blue-900">Contact</a>
            </div>
            
            <button id="mobile-menu-btn" class="md:hidden text-gray-700">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </nav>