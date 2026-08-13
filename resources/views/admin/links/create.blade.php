@extends('layouts.app')

@section('title', 'Tambah Buku - Manajemen Perpustakaan')

@section('content')

<div class="max-w-3xl mx-auto space-y-6 sm:space-y-8">

    {{-- HEADER --}}
    <div
        class="relative overflow-hidden bg-white p-5 sm:p-7 rounded-2xl border-2 border-slate-900 shadow-[5px_5px_0px_0px_#0f172a]"
    >

        {{-- Dekorasi --}}
        <div class="absolute -right-10 -top-10 w-32 h-32 bg-emerald-100 rounded-full opacity-70"></div>
        <div class="absolute right-8 top-6 opacity-10">
            <i data-lucide="book-open" class="w-20 h-20"></i>
        </div>

        <div class="relative flex items-center gap-4">

            <a href="{{ route('admin.links.index') }}"
                class="shrink-0 w-11 h-11 bg-emerald-100 hover:bg-emerald-200 border-2 border-slate-900 rounded-xl flex items-center justify-center shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-[1px_1px_0px_0px_#0f172a] transition-all">

                <i data-lucide="arrow-left"
                    class="w-5 h-5 text-slate-900 stroke-[3]"></i>

            </a>

            <div>
                <div class="flex items-center gap-2 mb-1">

                    <span
                        class="inline-flex items-center gap-1.5 text-[10px] uppercase tracking-wider font-black bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full border border-emerald-200">

                        <i data-lucide="library-big" class="w-3 h-3"></i>

                        Manajemen Perpustakaan

                    </span>

                </div>

                <h1 class="text-xl sm:text-2xl font-black text-slate-900">

                    Tambah Data Buku

                </h1>

                <p class="text-xs sm:text-sm text-slate-500 font-semibold mt-1">

                    Tambahkan koleksi buku baru ke sistem perpustakaan.

                </p>

            </div>

        </div>

    </div>


    {{-- FORM UTAMA --}}
    <div
        class="bg-white rounded-2xl border-2 border-slate-900 shadow-[5px_5px_0px_0px_#0f172a] p-5 sm:p-8"
    >

        {{-- HEADER FORM --}}
        <div class="flex items-center gap-3 pb-5 mb-6 border-b-2 border-dashed border-slate-200">

            <div
                class="w-11 h-11 bg-emerald-400 border-2 border-slate-900 rounded-xl flex items-center justify-center shadow-[3px_3px_0px_0px_#0f172a]"
            >

                <i data-lucide="book-plus"
                    class="w-5 h-5 text-slate-900 stroke-[2.5]"></i>

            </div>

            <div>

                <h2 class="font-black text-slate-900">

                    Informasi Buku

                </h2>

                <p class="text-xs font-semibold text-slate-500 mt-0.5">

                    Lengkapi informasi buku di bawah ini.

                </p>

            </div>

        </div>


        {{-- FORM --}}
        <form
            action="{{ route('admin.links.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >

            @csrf


            {{-- JUDUL BUKU --}}
            <div class="space-y-2">

                <label
                    for="title"
                    class="flex items-center gap-2 text-sm font-extrabold text-slate-900"
                >

                    <span
                        class="w-7 h-7 bg-emerald-100 border border-emerald-200 rounded-lg flex items-center justify-center"
                    >

                        <i data-lucide="book-open"
                            class="w-4 h-4 text-emerald-700"></i>

                    </span>

                    Judul Buku

                    <span class="text-rose-500">*</span>

                </label>


                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Laskar Pelangi"
                    required

                    class="w-full px-4 py-3.5 bg-slate-50 border-2 border-slate-900 rounded-xl
                    focus:outline-none focus:ring-4 focus:ring-emerald-500/20
                    focus:border-emerald-500 transition-all
                    font-semibold text-sm text-slate-900
                    placeholder:text-slate-400"
                >


                @error('title')

                    <p
                        class="text-xs font-bold text-rose-600 flex items-center gap-1"
                    >

                        <i data-lucide="circle-alert"
                            class="w-4 h-4"></i>

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- PENULIS / URL --}}
            <div class="space-y-2">

                <label
                    for="url"
                    class="flex items-center gap-2 text-sm font-extrabold text-slate-900"
                >

                    <span
                        class="w-7 h-7 bg-blue-100 border border-blue-200 rounded-lg flex items-center justify-center"
                    >

                        <i data-lucide="pen-line"
                            class="w-4 h-4 text-blue-700"></i>

                    </span>

                    Informasi Penulis

                    <span class="text-rose-500">*</span>

                </label>


                <input
                    type="text"
                    id="url"
                    name="url"
                    value="{{ old('url') }}"
                    placeholder="Contoh: Andrea Hirata"
                    required

                    class="w-full px-4 py-3.5 bg-slate-50 border-2 border-slate-900 rounded-xl
                    focus:outline-none focus:ring-4 focus:ring-emerald-500/20
                    focus:border-emerald-500 transition-all
                    font-semibold text-sm text-slate-900
                    placeholder:text-slate-400"
                >


                <p class="text-[11px] font-medium text-slate-400">

                    Masukkan nama penulis atau informasi utama buku.

                </p>


                @error('url')

                    <p
                        class="text-xs font-bold text-rose-600 flex items-center gap-1"
                    >

                        <i data-lucide="circle-alert"
                            class="w-4 h-4"></i>

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- COVER BUKU --}}
            <div class="space-y-3">

                <label
                    class="flex items-center gap-2 text-sm font-extrabold text-slate-900"
                >

                    <span
                        class="w-7 h-7 bg-amber-100 border border-amber-200 rounded-lg flex items-center justify-center"
                    >

                        <i data-lucide="image"
                            class="w-4 h-4 text-amber-700"></i>

                    </span>

                    Cover Buku

                    <span class="text-slate-400 font-medium text-xs">

                        (Opsional)

                    </span>

                </label>


                {{-- UPLOAD AREA --}}
                <div
                    id="preview-wrapper"
                    class="relative overflow-hidden rounded-2xl border-2 border-slate-900 bg-slate-50 transition-all"
                >


                    {{-- SAAT BELUM ADA GAMBAR --}}
                    <div
                        id="preview-empty"
                        class="flex flex-col items-center justify-center text-center gap-3 py-10 px-6 cursor-pointer hover:bg-emerald-50 transition-colors"
                    >

                        <div
                            class="w-14 h-14 bg-emerald-200 border-2 border-slate-900 rounded-2xl flex items-center justify-center shadow-[3px_3px_0px_0px_#0f172a]"
                        >

                            <i
                                data-lucide="image-plus"
                                class="w-7 h-7 text-slate-900 stroke-[2.5]"
                            ></i>

                        </div>


                        <div>

                            <p class="text-sm font-black text-slate-900">

                                Upload Cover Buku

                            </p>

                            <p
                                class="text-[11px] font-semibold text-slate-500 mt-1"
                            >

                                Klik area ini untuk memilih gambar cover buku

                            </p>

                            <p
                                class="text-[10px] font-medium text-slate-400 mt-2"
                            >

                                Format: JPG, PNG, WEBP • Maks. 2MB

                            </p>

                        </div>

                    </div>


                    {{-- SAAT GAMBAR DIPILIH --}}
                    <div id="preview-filled" class="hidden">

                        <div class="bg-slate-100 p-4">

                            <img
                                id="preview-img"
                                src=""
                                alt="Preview Cover Buku"
                                class="w-full max-h-72 object-contain rounded-xl"
                            >

                        </div>


                        <div
                            class="flex justify-between items-center gap-3 p-4 bg-white border-t-2 border-slate-900"
                        >

                            <div class="min-w-0">

                                <p
                                    id="preview-file-name"
                                    class="text-sm font-black text-slate-900 truncate"
                                >

                                    cover-buku.jpg

                                </p>

                                <p
                                    class="text-[10px] font-semibold text-emerald-600"
                                >

                                    Cover siap digunakan

                                </p>

                            </div>


                            <button
                                type="button"
                                id="preview-remove"

                                class="shrink-0 text-xs text-rose-700 bg-rose-100
                                hover:bg-rose-200 font-extrabold px-4 py-2
                                rounded-lg border-2 border-slate-900
                                shadow-[2px_2px_0px_0px_#0f172a]
                                hover:translate-x-0.5 hover:translate-y-0.5
                                hover:shadow-none transition-all"
                            >

                                Hapus

                            </button>

                        </div>

                    </div>

                </div>


                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/*"
                    class="hidden"
                >


                @error('image')

                    <p
                        class="text-xs font-bold text-rose-600 flex items-center gap-1"
                    >

                        <i data-lucide="circle-alert"
                            class="w-4 h-4"></i>

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- STATUS BUKU --}}
            <div class="pt-1">

                <label
                    for="is_active"
                    class="cursor-pointer select-none block"
                >

                    <div
                        class="flex items-center justify-between gap-4
                        bg-emerald-50 border-2 border-slate-900
                        rounded-2xl px-4 sm:px-5 py-4
                        shadow-[3px_3px_0px_0px_#0f172a]
                        hover:shadow-[5px_5px_0px_0px_#0f172a]
                        transition-all"
                    >

                        <div class="flex items-center gap-3">

                            <div
                                class="w-10 h-10 shrink-0
                                bg-emerald-200 border-2 border-slate-900
                                rounded-xl flex items-center justify-center"
                            >

                                <i
                                    data-lucide="circle-check-big"
                                    class="w-5 h-5 text-emerald-800 stroke-[2.5]"
                                ></i>

                            </div>


                            <div>

                                <p
                                    class="text-sm font-extrabold text-slate-900"
                                >

                                    Buku Tersedia

                                </p>

                                <p
                                    id="is_active_hint"
                                    class="text-[11px] font-semibold text-slate-500 mt-0.5"
                                >

                                    Buku akan ditampilkan sebagai tersedia

                                </p>

                            </div>

                        </div>


                        <input
                            type="checkbox"
                            id="is_active"
                            name="is_active"
                            class="sr-only peer"
                            {{ old('is_active') ? 'checked' : '' }}
                        >


                        <span
                            class="relative w-12 h-7 shrink-0
                            bg-slate-300 peer-checked:bg-emerald-500
                            rounded-full border-2 border-slate-900
                            transition-colors duration-300

                            after:content-['']
                            after:absolute
                            after:top-0.5
                            after:left-0.5
                            after:w-5
                            after:h-5
                            after:bg-white
                            after:rounded-full
                            after:border-2
                            after:border-slate-900
                            after:transition-transform

                            peer-checked:after:translate-x-5"
                        ></span>

                    </div>

                </label>

            </div>


            {{-- ACTION BUTTON --}}
            <div
                class="pt-6 flex flex-col-reverse sm:flex-row
                sm:justify-end gap-3 border-t-2
                border-dashed border-slate-200"
            >

                <a
                    href="{{ route('admin.links.index') }}"

                    class="flex items-center justify-center gap-2
                    bg-slate-100 hover:bg-slate-200
                    text-slate-900 font-extrabold
                    py-3 px-7 rounded-xl
                    border-2 border-slate-900
                    shadow-[3px_3px_0px_0px_#0f172a]
                    hover:translate-x-0.5 hover:translate-y-0.5
                    hover:shadow-[1px_1px_0px_0px_#0f172a]
                    transition-all"
                >

                    <i data-lucide="x" class="w-4 h-4"></i>

                    Batal

                </a>


                <button
                    type="submit"

                    class="flex items-center justify-center gap-2
                    bg-emerald-500 hover:bg-emerald-400
                    text-white font-black
                    py-3 px-8 rounded-xl
                    border-2 border-slate-900
                    shadow-[3px_3px_0px_0px_#0f172a]
                    hover:translate-x-0.5 hover:translate-y-0.5
                    hover:shadow-[1px_1px_0px_0px_#0f172a]
                    transition-all"
                >

                    <i
                        data-lucide="save"
                        class="w-5 h-5 stroke-[2.5]"
                    ></i>

                    Simpan Buku

                </button>

            </div>

        </form>

    </div>

</div>


{{-- JAVASCRIPT IMAGE PREVIEW --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('image');
    const previewEmpty = document.getElementById('preview-empty');
    const previewFilled = document.getElementById('preview-filled');
    const previewImage = document.getElementById('preview-img');
    const previewFileName = document.getElementById('preview-file-name');
    const previewRemove = document.getElementById('preview-remove');


    previewEmpty.addEventListener('click', function () {

        imageInput.click();

    });


    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (file) {

            previewImage.src = URL.createObjectURL(file);

            previewFileName.textContent = file.name;

            previewEmpty.classList.add('hidden');

            previewFilled.classList.remove('hidden');

        }

    });


    previewRemove.addEventListener('click', function () {

        imageInput.value = '';

        previewImage.src = '';

        previewFilled.classList.add('hidden');

        previewEmpty.classList.remove('hidden');

    });


    const toggle = document.getElementById('is_active');

    const hint = document.getElementById('is_active_hint');


    function updateStatus() {

        if (toggle.checked) {

            hint.textContent =
                'Buku akan ditampilkan sebagai tersedia';

        } else {

            hint.textContent =
                'Buku ditandai sebagai tidak tersedia';

        }

    }


    toggle.addEventListener('change', updateStatus);

    updateStatus();


    if (typeof lucide !== 'undefined') {

        lucide.createIcons();

    }

});

</script>

@endsection