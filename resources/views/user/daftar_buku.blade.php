@extends('layouts.user')

@section('title', 'Daftar Buku')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 w-full gap-3">
        @forelse ($books as $book)
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-4 flex flex-col gap-1">
                <div
                    class="relative bg-slate-300 h-48 mb-2 overflow-hidden rounded-lg flex flex-col items-center justify-center text-slate-400 border border-dashed border-slate-300">
                    <img src="{{ $book->cover ? asset('storage/' . $book->cover) : '' }}" alt="Cover {{ $book->judul }}"
                        class="w-full h-full object-cover">
                </div>
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-[18px]">{{ $book->judul }}</h3>
                    <span class="text-base bg-amber-200 px-1 rounded-full text-amber-800">{{ $book->genre }}</span>
                </div>
                <p class="mb-1">Stok : <span>{{ $book->stok }}</span></p>
                @if ($book->stok > 0)
                    <form action="{{ route('user.buku.pinjam', $book->id) }}" method="post">
                        @csrf
                        <button type="submit"
                            class="bg-blue-600 w-full p-1 text-center rounded-lg text-white font-semibold hover:bg-blue-500 hover:shadow-lg transition-all duration-200 ease-in-out cursor-pointer">
                            Pinjam
                        </button>
                    </form>
                @else
                    <button type="button" disabled
                        class="bg-slate-300 w-full p-1 text-center rounded-lg text-slate-500 font-semibold cursor-not-allowed">
                        Stok Habis
                    </button>
                @endif
            </div>
        @empty
            <p class="col-span-full text-center text-slate-500 py-8">Belum ada data</p>
        @endforelse
    </div>
@endsection