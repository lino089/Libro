<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <div class="w-full max-w-sm bg-white border border-slate-200 shadow-xl rounded-xl p-4">
        <h1 class="text-center font-bold text-2xl mb-5">Login</h1>
        <form action="{{ route('login.process') }}" method="post" class="flex flex-col gap-2">
            @csrf

            <div class="flex flex-col">
                <label for="email" class="font-semibold">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukan Email Anda"
                    class="p-2 border border-slate-200 rounded-lg">
                @error('email')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col mb-5">
                <label for="password" class="font-semibold">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukan Kata sandi Anda"
                    class="p-2 border border-slate-200 rounded-lg">
                @error('password')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="bg-blue-600 rounded-lg p-2 text-white font-semibold hover:bg-blue-400 hover:font-bold cursor-pointer transition-all duration-200 ease-in-out">Login</button>
            <span class="text-center text-xs mt-2">Belum punya akun? <a href="{{ route('register') }}"
                    class="text-blue-700 hover:underline hover:text-blue-400">Daftar</a></span>
        </form>
    </div>
</body>

</html>