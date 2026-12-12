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
        class="bg-white h-fit w-full flex items-center justify-between p-2 px-7 border-b border-slate-200 shadow-xs">
        <div class="flex gap-3">
            <button type="button" class="text-2xl"><i class="bi bi-list"></i></button>
            <h1 class="font-bold text-2xl">Libro</h1>
        </div>


        <div class="relative" id="profile-dropdown-container">
            <button id="profile-btn" type="button" aria-expanded="false" class="text-slate-500 text-2xl"><i
                    class="bi bi-person-circle"></i></button>
            <div id="profile-menu"
                class="hidden absolute right-0 mt-2 w-34 bg-white rounded-lg shadow-2xs border border-slate-200 overflow-hidden z-50 transition-all duration-200 p-2">
                <a href="{{ route('admin.profil') }}" class="block px-2 py-1 hover:bg-slate-200 mb-2 transition-all duration-200 ease-in-out"><i
                        class="bi bi-person-circle mr-2"></i>Profil</a>
                <hr class="text-slate-200">
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit" class="block px-2 py-1 cursor-pointer w-full hover:bg-slate-200 mt-2 transition-all duration-200 ease-in-out"><i class="bi bi-box-arrow-right mr-2"></i>Logout</button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex flex-1">
        <aside class="flex flex-col w-64 bg-white p-4 border-r border-slate-200 shadow-xs">
            <div class="w-full">
                <ul class="flex flex-col w-full text-[18px] gap-1 ">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="block px-3 py-2 {{ request()->routeIs('dasboard') ? 'bg-slate-200 font-bold' : 'hover:font-semibold hover:bg-slate-100 hover:rounded-lg'}}">Dashboard</a>
                    </li>
                    <li><a href="{{ route('admin.kelola-buku') }}"
                            class="block px-3 py-2 {{ request()->routeIs('kelola-buku') ? 'bg-slate-200 font-bold' : 'hover:font-semibold hover:bg-slate-100 hover:rounded-lg'}}">Kelola
                            Buku</a></li>
                    <li><a href="{{ route('admin.kelola-peminjaman') }}"
                            class="block px-3 py-2 {{ request()->routeIs('kelola-peminjaman') ? 'bg-slate-200 font-bold' : 'hover:font-semibold hover:bg-slate-100 hover:rounded-lg'}}">Kelola
                            Peminjaman</a></li>
                    <li><a href="{{ route('admin.kelola-pengguna') }}"
                            class="block px-3 py-2 {{ request()->routeIs('kelola-pengguna') ? 'bg-slate-200 font-bold' : 'hover:font-semibold hover:bg-slate-100 hover:rounded-lg'}}">Kelola
                            Pengguna</a></li>
                </ul>
            </div>
        </aside>

        <main class="relative flex-1 p-5">
            @yield('content')
        </main>
    </div>
</body>

</html>