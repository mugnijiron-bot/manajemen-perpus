@extends('layouts.app')

@section('title', 'Edit Buku - Admin Perpustakaan')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="bg-white p-5 sm:p-6 rounded-2xl
                border-2 border-slate-900
                shadow-[4px_4px_0px_0px_#0f172a]">

        <div class="flex items-center gap-3">

            <a href="{{ route('admin.links.index') }}"
               class="bg-green-200 hover:bg-green-300
                      p-2 rounded-xl
                      border-2 border-slate-900
                      shadow-[2px_2px_0px_0px_#0f172a]
                      transition">

                <i data-lucide="arrow-left"
                   class="w-5 h-5 stroke-[2.5]">
                </i>

            </a>

            <div>

                <h1 class="text-xl sm:text-2xl
                           font-black text-slate-900">

                    Edit Data Buku

                </h1>

                <p class="text-xs sm:text-sm
                          text-slate-500 mt-1">

                    Perbarui informasi buku yang dipilih.

                </p>

            </div>

        </div>

    </div>


    {{-- Form --}}
    <div class="bg-white
                rounded-2xl
                border-2 border-slate-900
                shadow-[5px_5px_0px_0px_#0f172a]
                p-6 sm:p-8">

        <form
            action="{{ route('admin.links.update', $link->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6">

            @csrf

            @method('PUT')


            {{-- Judul --}}
            <div class="space-y-2">

                <label for="title"
                       class="block text-sm
                              font-extrabold
                              text-slate-900">

                    Judul Buku
                    <span class="text-rose-500">*</span>

                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $link->title) }}"
                    required
                    class="w-full
                           px-4 py-3
                           bg-slate-50
                           border-2 border-slate-900
                           rounded-xl
                           focus:outline-none
                           focus:ring-4
                           focus:ring-green-500/20
                           focus:border-green-600
                           font-medium">

                @error('title')

                    <p class="text-xs
                              font-bold
                              text-rose-600">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- URL --}}
            <div class="space-y-2">

                <label for="url"
                       class="block text-sm
                              font-extrabold
                              text-slate-900">

                    Link Buku
                    <span class="text-rose-500">*</span>

                </label>

                <input
                    type="url"
                    id="url"
                    name="url"
                    value="{{ old('url', $link->url) }}"
                    required
                    class="w-full
                           px-4 py-3
                           bg-slate-50
                           border-2 border-slate-900
                           rounded-xl
                           focus:outline-none
                           focus:ring-4
                           focus:ring-green-500/20
                           focus:border-green-600
                           font-medium">

                @error('url')

                    <p class="text-xs
                              font-bold
                              text-rose-600">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- Gambar Lama --}}
            <div class="space-y-3">

                <label class="block text-sm
                              font-extrabold
                              text-slate-900">

                    Sampul Buku

                </label>


                @if($link->image)

                    <div class="bg-slate-50
                                border-2
                                border-slate-200
                                rounded-xl
                                p-4">

                        <p class="text-[10px]
                                  font-black
                                  text-slate-500
                                  uppercase
                                  tracking-wider
                                  mb-3">

                            Sampul Saat Ini

                        </p>

                        <img
                            src="{{ asset('storage/' . $link->image) }}"
                            alt="{{ $link->title }}"
                            class="w-28 h-36
                                   object-cover
                                   rounded-xl
                                   border-2 border-slate-900
                                   shadow-[3px_3px_0px_0px_#0f172a]">

                    </div>

                @else

                    <div class="bg-slate-50
                                border-2
                                border-dashed
                                border-slate-300
                                rounded-xl
                                p-6
                                text-center">

                        <i data-lucide="image-off"
                           class="w-8 h-8
                                  mx-auto
                                  text-slate-400">
                        </i>

                        <p class="text-xs
                                  font-bold
                                  text-slate-500
                                  mt-2">

                            Belum ada sampul buku.

                        </p>

                    </div>

                @endif


                {{-- Upload --}}
                <div>

                    <label for="image"
                           class="block
                                  text-xs
                                  font-bold
                                  text-slate-500
                                  mb-2">

                        Ganti Sampul
                        <span class="font-medium">
                            (Opsional)
                        </span>

                    </label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                        class="w-full
                               px-3 py-3
                               bg-slate-50
                               border-2
                               border-slate-900
                               rounded-xl
                               text-sm
                               font-medium">

                </div>


                @error('image')

                    <p class="text-xs
                              font-bold
                              text-rose-600">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- Status --}}
            <div>

                <label
                    class="flex items-center
                           justify-between
                           gap-4
                           bg-green-50
                           border-2 border-slate-900
                           rounded-xl
                           px-4 py-4
                           cursor-pointer">

                    <div class="flex
                                items-center
                                gap-3">

                        <div class="w-10 h-10
                                    bg-green-200
                                    border-2
                                    border-slate-900
                                    rounded-lg
                                    flex items-center
                                    justify-center">

                            <i data-lucide="book-check"
                               class="w-5 h-5">
                            </i>

                        </div>

                        <div>

                            <p class="text-sm
                                      font-black">

                                Buku Tersedia

                            </p>

                            <p class="text-xs
                                      text-slate-500">

                                Tampilkan buku
                                kepada pengguna.

                            </p>

                        </div>

                    </div>


                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        class="w-5 h-5
                               accent-green-600"
                        {{ old('is_active', $link->is_active) ? 'checked' : '' }}>

                </label>

            </div>


            {{-- Tombol --}}
            <div class="pt-5
                        border-t-2
                        border-dashed
                        border-slate-200
                        flex flex-col
                        sm:flex-row
                        justify-end
                        gap-3">

                <a
                    href="{{ route('admin.links.index') }}"
                    class="bg-slate-100
                           text-slate-900
                           font-extrabold
                           py-3 px-6
                           rounded-xl
                           border-2 border-slate-900
                           shadow-[3px_3px_0px_0px_#0f172a]
                           text-center">

                    Batal

                </a>


                <button
                    type="submit"
                    class="bg-green-500
                           hover:bg-green-400
                           text-slate-950
                           font-extrabold
                           py-3 px-7
                           rounded-xl
                           border-2 border-slate-900
                           shadow-[3px_3px_0px_0px_#0f172a]
                           flex items-center
                           justify-center gap-2">

                    <i data-lucide="save"
                       class="w-5 h-5">
                    </i>

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</div>


<script>
    lucide.createIcons();
</script>

@endsection