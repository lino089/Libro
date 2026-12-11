<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-md p-4 bg-white rounded-xl shadow-xl border border-slate-200">
        <h1 class="text-center font-bold text-2xl mb-5">Registrasi</h1>
        <form action="{{ route('register.process') }}" method="post" class="flex flex-col gap-2">
            @csrf

            <div class="flex flex-col">
                <label for="name" class="font-semibold">Nama</label>
                <input type="text" id="name" name="name" placeholder="Masukan nama" value="{{ old('name') }}"
                    class="p-2 border border-slate-200 rounded-lg">
                @error('name')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col">
                <label for="email" class="font-semibold">Email</label>
                <input type="email" id="email" name="email" placeholder="Masukan email valid" value="{{ old('email') }}"
                    class="p-2 border border-slate-200 rounded-lg">
                @error('email')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            
            <div class="flex flex-col">
                <label for="alamat" class="font-semibold">Alamat</label>
                <input type="text" id="alamat" name="alamat" placeholder="Masukan Alamat Anda"
                    class="p-2 border border-slate-200 rounded-lg">
                @error('alamat')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            
            <div class="flex flex-col">
                <label for="no_telp" class="font-semibold">Nomor HP</label>
                <input type="text" id="no_telp" name="no_telp" placeholder="Contoh : 08xxxxxxxxxx"
                    class="p-2 border border-slate-200 rounded-lg">
                @error('no_telp')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col">
                <label for="password" class="font-semibold">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukan password"
                    class="p-2 border border-slate-200 rounded-lg">
                @error('password')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>


            <label for="password_confirmation" class="font-semibold">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Konfimasi Password"
                class="p-2 border border-slate-200 rounded-lg">
            @error('password_confirmation')
                <p class="text-red-600">{{ $message }}</p>
            @enderror


            <br>

            <div class="flex flex-col">
                <button type="submit"
                    class="bg-blue-600 rounded-lg text-white font-semibold p-2 hover:bg-blue-400 hover:font-bold transition-all duration-200 ease-in-out cursor-pointer">Registrasi</button>
                <span class="text-xs text-center mt-2">Sudah punya akun? <a href="{{ route('login') }}"
                        class="text-blue-700 hover:underline hover:text-blue-400">Login</a></span>
            </div>
        </form>
    </div>
</body>

</html>