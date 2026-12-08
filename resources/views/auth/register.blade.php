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
        <form action="" method="post" class="flex flex-col">
            <label for="name" class="font-semibold">Nama</label>
            <input type="text" id="name" name="name" placeholder="Masukan nama" class="p-2 border border-slate-200 rounded-lg">
            <br>
            
            <label for="email" class="font-semibold">Email</label>
            <input type="email" id="email" name="email" placeholder="Masukan email valid" class="p-2 border border-slate-200 rounded-lg">
            <br>

            <label for="pass" class="font-semibold">Password</label>
            <input type="password" id="pass" name="pass" placeholder="Masukan password" class="p-2 border border-slate-200 rounded-lg">
            <br>

            <label for="passConfirm" class="font-semibold">Konfirmasi Password</label>
            <input type="password" id="passConfirm" name="passConfirm" placeholder="Konfimasi Password" class="p-2 border border-slate-200 rounded-lg">
            <br>

            <button type="submit" class="bg-blue-600 rounded-lg text-white font-semibold p-2 hover:bg-blue-400 hover:font-bold transition-all duration-200 ease-in-out cursor-pointer">Registrasi</button>
            <span class="text-xs text-center mt-2">Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-700 hover:underline hover:text-blue-400">Login</a></span>
        </form>
    </div>
</body>
</html>