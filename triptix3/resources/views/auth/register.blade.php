@extends('layouts.app') @section('title', 'Pendaftaran akun') @section('content')
<section>
    <div class="min-h-screen bg-slate-600 flex items-center justify-center flex-wrap py-5">
        <div class="bg-slate-800 flex rounded-2xl shadow-lg p-5 max-w-3xl w-full flex-col md:flex-row">
            <div class="w-full md:w-1/2 p-5">
                <h1 class="font-bold text-white mb-4 text-center text-3xl">Daftar</h1>

                <form action="{{ route('register') }}" method="post" class="flex flex-col space-y-1 grid-cols-2 gap-2">
                    @csrf <label for="email" class="text-white font-semibold mb-2">Email :</label>
                    <input type="email" name="email" id="email" placeholder="contohemail@gmail.com" required 
                           class="py-1 px-2 text-center rounded-lg @error('email') border-red-500 @enderror" value="{{ old('email') }}">

                    <label for="namaDepan" class="text-white font-semibold">Nama Depan :</label>
                    <input type="text" name="namaDepan" id="namaDepan" placeholder="Nama depan" required 
                           class="text-center py-1 px-2 w-full rounded-lg @error('namaDepan') border-red-500 @enderror" value="{{ old('namaDepan') }}">

                    <label for="namaBelakang" class="text-white font-semibold">Nama Belakang :</label>
                    <input type="text" name="namaBelakang" id="namaBelakang" placeholder="Nama Belakang" 
                           class="text-center py-1 px-2 w-full rounded-lg" value="{{ old('namaBelakang') }}">

                    <label for="tgllahir" class="text-white font-semibold">Tanggal Lahir :</label>
                    <input type="date" name="tgllahir" id="tgllahir" required 
                           class="text-center py-1 px-2 w-full rounded-lg @error('tgllahir') border-red-500 @enderror" value="{{ old('tgllahir') }}">

                    <label for="password" class="text-white font-semibold mb-2">Masukan Kata Sandi baru :</label>
                    <input type="password" name="password" id="password" required 
                           class="text-center py-1 px-2 rounded-lg @error('password') border-red-500 @enderror">

                    <label for="password_confirmation" class="text-white font-semibold mb-2">Konfirmasi Kata Sandi :</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required 
                           class="text-center py-1 px-2 rounded-lg">

                    <div class="flex justify-center mt-4">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold rounded-full text-sm px-4 py-2 mb-4">Daftar</button>
                    </div>

                    <p class="text-center text-white font-bold">Sudah punya akun?
                        <a class="text-blue-500 font-semibold hover:text-lime-400" href="{{ route('login') }}">Klik disini</a>
                    </p>
                </form>
            </div>

            <div class="w-full md:w-1/2 bg-cover bg-center rounded-3xl overflow-hidden" 
                 style="background-image:url('{{ asset('img/86ea8970-535d-40c2-8979-90cf7fcc4f65-644a3194a7e0fa085b0670a2.jpg') }}');">
                <div class="p-8 flex flex-col items-center justify-center h-full bg-black bg-opacity-50">
                    <h1 class="text-center text-white font-semibold text-2xl">Daftar TripTix</h1>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection