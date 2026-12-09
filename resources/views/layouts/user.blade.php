<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'admin')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex flex-col min-h-screen bg-gray-100">
    <header
        class="bg-white h-fit w-full flex items-center justify-between py-3 px-8 border-b border-slate-200 shadow-xs">
        <div class="flex gap-3">
            <button type="button" class="text-2xl"><i class="bi bi-list"></i></button>
            <h1 class="font-bold text-2xl">Libro</h1>
        </div>

        <button class="text-2xl text-slate-600"><i class="bi bi-person-circle"></i></button>
    </header>

    <div class="flex flex-1">
        <aside class="flex flex-col w-64 bg-white p-4 border-r border-slate-200 shadow-xs">
            <div class="w-full">
                <ul class="flex flex-col w-full text-[18px] gap-1 ">
                    <li><a href="{{ route('user.dashboard') }}"
                            class="block px-3 py-2 {{ request()->routeIs('dasboard') ? 'bg-slate-200 font-bold' : 'hover:font-semibold hover:bg-slate-100 hover:rounded-lg'}}">Dashboard</a>
                    </li>
                    <li><a href="{{ route('user.daftar-buku') }}"
                            class="block px-3 py-2 {{ request()->routeIs('kelola-buku') ? 'bg-slate-200 font-bold' : 'hover:font-semibold hover:bg-slate-100 hover:rounded-lg'}}">Daftar
                            Buku</a></li>
                    <li><a href="{{ route('user.peminjaman') }}"
                            class="block px-3 py-2 {{ request()->routeIs('kelola-peminjaman') ? 'bg-slate-200 font-bold' : 'hover:font-semibold hover:bg-slate-100 hover:rounded-lg'}}">Peminjaman</a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button type="submit" class="block px-3 py-2">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </aside>

        <main class="p-5 flex-1">
            @yield('content')
        </main>
    </div>
</body>

</html>