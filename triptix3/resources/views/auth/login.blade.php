@extends('layouts.app') @section('title', 'Halaman Login') @section('content')
<main>
<section class="bg-slate-600 min-h-screen flex items-center justify-center flex-wrap">
    <div class="bg-slate-800 flex rounded-2xl shadow-lg p-5 max-w-3xl w-full flex-col md:flex-row">
        <div class="w-full md:w-1/2 p-5">
            <h1 class="font-bold text-white mb-9 text-center text-3xl">Login</h1>
            
            @error('email')
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded relative mb-4 text-center">
                <span>{{ $message }}</span> </div>
            @enderror

            <form action="{{ route('login') }}" method="post" class="flex flex-col space-y-2">
                @csrf <label for="email" class="text-white font-semibold mb-2">Email :</label>
                <input type="email" name="email" id="email" placeholder="contohemail@gmail.com" required
                    class="rounded-lg p-3 w-full text-center" value="{{ old('email') }}" />
                
                <label for="password" class="text-white font-semibold mb-2">Password:</label>
                <input type="password" name="password" id="password" required
                    class="rounded-lg p-3 w-full text-center" />

                <div class="flex items-center justify-between mt-2">
                    <div class="flex items-center">
                        <input class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" 
                               type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="ml-2 block text-sm text-white" for="remember">
                            Remember Me
                        </label>
                    </div>
                </div>

                <div class="flex flex-col mt-4">
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold rounded-full text-sm px-4 py-2 mb-4 w-20">Login</button>
                    <p class="text-center text-white font-bold">Belum punya akun ?
                        <a class="text-blue-500 font-semibold hover:text-lime-400" href="{{ route('register') }}">Klik disini</a>
                    </p>
                </div>
            </form>
        </div>

        <div class="w-full md:w-1/2 bg-cover bg-center rounded-3xl overflow-hidden"
            style="background-image:url('{{ asset('img/86ea8970-535d-40c2-8979-90cf7fcc4f65-644a3194a7e0fa085b0670a2.jpg') }}');">
            <div class="p-8 flex flex-col items-center justify-center h-full bg-black bg-opacity-50">
                <h1 class="text-center text-white font-semibold text-2xl" style="text-shadow:black 1px 2px;">TripTix</h1>
            </div>
        </div>
    </div>
</section>
</main>
@endsection