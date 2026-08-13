@extends('layouts.app')

@section('title', 'Data Buku - Admin Perpustakaan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="bg-white p-5 rounded-2xl border-2 border-slate-900
                shadow-[4px_4px_0px_0px_#0f172a]
                flex flex-col sm:flex-row justify-between gap-4">

        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900
                       flex items-center gap-3">
                <span class="w-3 h-3 bg-green-500 rounded-full
                             border border-slate-900"></span>
                Data Buku
            </h1>

            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Kelola koleksi buku perpustakaan.
            </p>
        </div>

        <a href="{{ route('admin.links.create') }}"
           class="bg-green-500 hover:bg-green-400 text-slate-950
                  font-extrabold py-3 px-5 rounded-xl
                  border-2 border-slate-900
                  shadow-[3px_3px_0px_0px_#0f172a]
                  flex items-center justify-center gap-2">

            <i data-lucide="plus" class="w-5 h-5"></i>
            Tambah Buku
        </a>
    </div>


    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        {{-- Total Buku --}}
        <div class="bg-green-100 p-4 rounded-2xl border-2 border-slate-900
                    shadow-[3px_3px_0px_0px_#0f172a]">

            <div class="flex justify-between items-center">

                <div>
                    <p class="text-xs font-bold text-slate-500">
                        TOTAL BUKU
                    </p>

                    <h2 class="text-2xl font-black text-slate-900">
                        {{ $links->total() }}
                    </h2>
                </div>

                <i data-lucide="book-open"
                   class="w-8 h-8 text-green-600"></i>

            </div>
        </div>


        {{-- Tersedia --}}
        <div class="bg-emerald-100 p-4 rounded-2xl border-2 border-slate-900
                    shadow-[3px_3px_0px_0px_#0f172a]">

            <div class="flex justify-between items-center">

                <div>
                    <p class="text-xs font-bold text-slate-500">
                        TERSEDIA
                    </p>

                    <h2 class="text-2xl font-black text-slate-900">
                        {{ $links->where('is_active', true)->count() }}
                    </h2>
                </div>

                <i data-lucide="check-circle"
                   class="w-8 h-8 text-emerald-600"></i>

            </div>
        </div>


        {{-- Dipinjam --}}
        <div class="bg-yellow-100 p-4 rounded-2xl border-2 border-slate-900
                    shadow-[3px_3px_0px_0px_#0f172a]">

            <div class="flex justify-between items-center">

                <div>
                    <p class="text-xs font-bold text-slate-500">
                        DIPINJAM
                    </p>

                    <h2 class="text-2xl font-black text-slate-900">
                        {{ $links->where('is_active', false)->count() }}
                    </h2>
                </div>

                <i data-lucide="book-marked"
                   class="w-8 h-8 text-yellow-600"></i>

            </div>
        </div>

    </div>


    {{-- Data Buku --}}
    <div class="bg-white rounded-2xl border-2 border-slate-900
                shadow-[5px_5px_0px_0px_#0f172a] overflow-hidden">


        {{-- Header Table --}}
        <div class="hidden lg:grid grid-cols-12 gap-4
                    bg-green-100 px-6 py-4
                    border-b-2 border-slate-900
                    text-xs font-black uppercase">

            <div class="col-span-5">
                Informasi Buku
            </div>

            <div class="col-span-2">
                Status
            </div>

            {{-- DIUBAH DARI KATEGORI --}}
            <div class="col-span-3">
                Total Klik
            </div>

            <div class="col-span-2 text-right">
                Aksi
            </div>

        </div>


        {{-- Isi Data --}}
        <div class="divide-y-2 divide-slate-900">

            @forelse($links as $link)

            <div class="p-4 sm:p-5
                        flex flex-col lg:grid lg:grid-cols-12
                        gap-4 items-center hover:bg-green-50">


                {{-- Buku --}}
                <div class="lg:col-span-5 flex items-center gap-3 w-full">

                    @if($link->image)

                        <img src="{{ asset('storage/'.$link->image) }}"
                             class="w-12 h-12 object-cover rounded-xl
                                    border-2 border-slate-900"
                             alt="{{ $link->title }}">

                    @else

                        <div class="w-12 h-12 bg-green-200 rounded-xl
                                    border-2 border-slate-900
                                    flex items-center justify-center">

                            <i data-lucide="book-open"></i>

                        </div>

                    @endif


                    <div class="overflow-hidden">

                        <h3 class="font-black text-sm truncate">
                            {{ $link->title }}
                        </h3>

                        <p class="text-xs text-slate-500 truncate">
                            ISBN: {{ $link->url }}
                        </p>

                    </div>

                </div>


                {{-- Status --}}
                <div class="lg:col-span-2 w-full">

                    @if($link->is_active)

                        <span class="inline-flex items-center gap-1
                                     px-2.5 py-1
                                     bg-green-200 text-green-900
                                     rounded-lg border-2 border-slate-900
                                     text-xs font-black">

                            <span class="w-1.5 h-1.5
                                         bg-green-600 rounded-full">
                            </span>

                            Tersedia

                        </span>

                    @else

                        <span class="inline-flex items-center gap-1
                                     px-2.5 py-1
                                     bg-yellow-200 text-yellow-900
                                     rounded-lg border-2 border-slate-900
                                     text-xs font-black">

                            <span class="w-1.5 h-1.5
                                         bg-yellow-600 rounded-full">
                            </span>

                            Dipinjam

                        </span>

                    @endif

                </div>


                {{-- TOTAL KLIK --}}
                <div class="lg:col-span-3 w-full">

                    <span class="inline-flex items-center gap-1
                                 px-2.5 py-1
                                 bg-blue-50
                                 text-blue-800
                                 rounded-lg
                                 border border-blue-300
                                 text-xs font-bold">

                        <i data-lucide="mouse-pointer-click"
                           class="w-3.5 h-3.5">
                        </i>

                        {{ $link->clicks ?? 0 }} Klik

                    </span>

                </div>


                {{-- Aksi --}}
                <div class="lg:col-span-2 flex gap-2 w-full lg:justify-end">

                    <a href="{{ route('admin.links.edit', $link->id) }}"
                       class="flex-1 lg:flex-none px-4 py-2
                              text-center bg-sky-200
                              rounded-lg border-2 border-slate-900
                              text-xs font-bold">

                        Edit

                    </a>


                    <form action="{{ route('admin.links.destroy', $link->id) }}"
                          method="POST"
                          class="flex-1 lg:flex-none"
                          onsubmit="return confirm('Hapus data buku ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="w-full px-4 py-2
                                       bg-rose-200 rounded-lg
                                       border-2 border-slate-900
                                       text-xs font-bold">

                            Hapus

                        </button>

                    </form>

                </div>

            </div>


            @empty

            {{-- Data Kosong --}}
            <div class="p-12 text-center">

                <div class="inline-flex p-4 bg-green-100
                            rounded-2xl border-2 border-slate-900">

                    <i data-lucide="book-open"
                       class="w-8 h-8">
                    </i>

                </div>

                <h3 class="mt-3 font-black">
                    Belum Ada Buku
                </h3>

                <p class="text-xs text-slate-500 mt-1">
                    Tambahkan buku untuk memulai koleksi perpustakaan.
                </p>

            </div>

            @endforelse

        </div>


        {{-- Pagination --}}
        @if($links->hasPages())

            <div class="bg-slate-50
                        border-t-2 border-slate-900
                        px-5 py-4">

                {{ $links->links('vendor.pagination.custom') }}

            </div>

        @endif

    </div>

</div>


<script>
    lucide.createIcons();
</script>
@endsection