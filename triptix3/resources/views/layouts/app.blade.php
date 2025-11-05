<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'TripTix')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 1s ease-out; }
        /* Definisikan bg-dark-blue jika tidak ada di Tailwind default */
        .bg-dark-blue { background-color: #1a202c; } 
    </style>
</head>
<body class="bg-slate-600">
<nav class="bg-dark-blue border-slate-200 dark:bg-gray-900 sticky top-0 z-50">
    <div class="max-w-screen-xl flex flex-col md:flex-row items-center justify-between mx-auto p-4">
        <a href="{{ url('/') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="{{ asset('Logo.png') }}" class="h-8 w-full" alt="Logo" />
            <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white text-white">TripTix</span>
        </a>
        
        @auth
        <div class="hidden md:flex md:w-auto items-center space-x-8">
            <ul class="flex flex-row font-medium p-0 mt-0 space-x-8">
                <li><a href="{{ route('dashboard') }}" class="py-2 px-3 text-white rounded hover:text-yellow-400">Dashboard</a></li>
                <li><a href="{{ route('profile') }}" class="py-2 px-3 text-white rounded hover:text-yellow-400">Profile</a></li>
                </ul>
        </div>
        @endauth

        <div class="flex items-center space-x-2">
            @auth
                <span class="text-white text-lg hidden md:block">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-white text-lg hover:text-yellow-400">
                        <i class="fas fa-sign-out-alt mr-1"></i>Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-white text-2xl">
                    <i class="fas fa-user-circle"></i>
                </a>
                <a href="{{ route('login') }}" class="text-white text-lg hover:text-yellow-400">
                    Login
                </a>
                 <a href="{{ route('register') }}" class="text-white text-lg hover:text-yellow-400">
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>

<main>
    @if(session('success'))
    <div class="max-w-screen-xl mx-auto p-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
        {{ session('success') }}
    </div>
    @endif
    
    @if($errors->any() && !request()->routeIs('login')) {{-- Jangan tampilkan di login, krn login ada error spesifik --}}
    <div class="max-w-screen-xl mx-auto p-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @yield('content')
</main>
</body>
</html>