<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Perpustakaan Digital</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system,
                BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .bg-library {
            background:
                radial-gradient(circle at top left, rgba(16, 185, 129, 0.16), transparent 35%),
                radial-gradient(circle at bottom right, rgba(5, 150, 105, 0.12), transparent 35%),
                #f8fafc;
        }

        .book-pattern {
            background-image:
                linear-gradient(rgba(16, 185, 129, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(16, 185, 129, 0.035) 1px, transparent 1px);
            background-size: 32px 32px;
        }

        .glass {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
        }
    </style>
</head>

<body class="min-h-screen bg-library book-pattern text-slate-900">

    <div class="min-h-screen flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md">

            <!-- BRAND -->
            <div class="text-center mb-8">

                <!-- Logo -->
                <div class="relative inline-flex mb-5">

                    <div class="absolute inset-0 bg-slate-900 rounded-3xl translate-x-1.5 translate-y-1.5"></div>

                    <div class="relative w-20 h-20 bg-emerald-500 border-2 border-slate-900 rounded-3xl flex items-center justify-center">

                        <i data-lucide="library"
                           class="w-10 h-10 text-white stroke-[2.2]">
                        </i>

                    </div>

                </div>

                <h1 class="text-3xl font-black tracking-tight text-slate-900">
                    Perpustakaan Digital
                </h1>

                <p class="text-sm font-semibold text-slate-500 mt-2">
                    Sistem Manajemen Buku & Perpustakaan
                </p>

            </div>


            <!-- LOGIN CARD -->
            <div class="glass border-2 border-slate-900 rounded-3xl p-6 sm:p-8
                        shadow-[7px_7px_0px_0px_#0f172a]">

                <!-- CARD HEADER -->
                <div class="mb-7">

                    <div class="flex items-center gap-3">

                        <div class="w-11 h-11 bg-emerald-100 border-2 border-emerald-500
                                    rounded-xl flex items-center justify-center">

                            <i data-lucide="log-in"
                               class="w-5 h-5 text-emerald-700 stroke-[2.5]">
                            </i>

                        </div>

                        <div>
                            <h2 class="text-xl font-black text-slate-900">
                                Selamat Datang
                            </h2>

                            <p class="text-xs font-semibold text-slate-500 mt-0.5">
                                Silakan masuk ke akun administrator
                            </p>
                        </div>

                    </div>

                </div>


                <!-- ERROR -->
                @if($errors->any())

                    <div class="mb-6 bg-rose-50 border-2 border-rose-500
                                rounded-xl p-4 flex items-start gap-3">

                        <div class="w-8 h-8 bg-rose-100 rounded-lg flex items-center justify-center shrink-0">

                            <i data-lucide="alert-circle"
                               class="w-4 h-4 text-rose-600">
                            </i>

                        </div>

                        <div>
                            <p class="text-sm font-black text-rose-700">
                                Login gagal
                            </p>

                            <p class="text-xs font-semibold text-rose-600 mt-1">
                                {{ $errors->first() }}
                            </p>
                        </div>

                    </div>

                @endif


                <!-- FORM -->
                <form action="{{ route('login.post') }}"
                      method="POST"
                      class="space-y-5">

                    @csrf


                    <!-- EMAIL -->
                    <div>

                        <label for="email"
                               class="block text-sm font-black text-slate-800 mb-2">

                            Email

                        </label>

                        <div class="relative">

                            <div class="absolute left-0 top-0 h-full w-12
                                        flex items-center justify-center">

                                <i data-lucide="mail"
                                   class="w-5 h-5 text-slate-400">
                                </i>

                            </div>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email Anda"
                                required
                                autofocus

                                class="w-full pl-12 pr-4 py-3.5
                                       bg-slate-50
                                       border-2 border-slate-900
                                       rounded-xl
                                       text-sm font-semibold
                                       text-slate-900
                                       placeholder:text-slate-400
                                       outline-none
                                       transition-all

                                       focus:bg-white
                                       focus:border-emerald-500
                                       focus:ring-4
                                       focus:ring-emerald-500/15">

                        </div>

                    </div>


                    <!-- PASSWORD -->
                    <div>

                        <div class="flex items-center justify-between mb-2">

                            <label for="password"
                                   class="block text-sm font-black text-slate-800">

                                Kata Sandi

                            </label>

                        </div>

                        <div class="relative">

                            <div class="absolute left-0 top-0 h-full w-12
                                        flex items-center justify-center">

                                <i data-lucide="lock"
                                   class="w-5 h-5 text-slate-400">
                                </i>

                            </div>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                required

                                class="w-full pl-12 pr-12 py-3.5
                                       bg-slate-50
                                       border-2 border-slate-900
                                       rounded-xl
                                       text-sm font-semibold
                                       text-slate-900
                                       placeholder:text-slate-400
                                       outline-none
                                       transition-all

                                       focus:bg-white
                                       focus:border-emerald-500
                                       focus:ring-4
                                       focus:ring-emerald-500/15">


                            <!-- SHOW PASSWORD -->

                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute right-0 top-0 h-full w-12
                                       flex items-center justify-center
                                       text-slate-400
                                       hover:text-emerald-600
                                       transition-colors">

                                <i id="password-icon"
                                   data-lucide="eye"
                                   class="w-5 h-5">
                                </i>

                            </button>

                        </div>

                    </div>


                    <!-- REMEMBER -->
                    <div class="flex items-center gap-2 pt-1">

                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            class="w-4 h-4 accent-emerald-500">

                        <label for="remember"
                               class="text-xs font-bold text-slate-500 cursor-pointer">

                            Ingat saya di perangkat ini

                        </label>

                    </div>


                    <!-- BUTTON -->
                    <button
                        type="submit"

                        class="w-full relative group mt-2">

                        <div class="absolute inset-0
                                    bg-slate-900
                                    rounded-xl
                                    translate-x-1.5
                                    translate-y-1.5">
                        </div>

                        <div class="relative
                                    w-full
                                    bg-emerald-500
                                    hover:bg-emerald-400
                                    border-2 border-slate-900
                                    rounded-xl
                                    py-3.5
                                    text-slate-950
                                    font-black
                                    text-sm
                                    flex items-center justify-center gap-2
                                    transition-all
                                    group-active:translate-x-1.5
                                    group-active:translate-y-1.5">

                            <i data-lucide="log-in"
                               class="w-5 h-5 stroke-[2.5]">
                            </i>

                            Masuk ke Dashboard

                        </div>

                    </button>

                </form>


                <!-- FOOTER CARD -->
                <div class="mt-7 pt-5 border-t-2 border-dashed border-slate-200">

                    <div class="flex items-center justify-center gap-2 text-slate-400">

                        <i data-lucide="shield-check"
                           class="w-4 h-4 text-emerald-500">
                        </i>

                        <p class="text-[11px] font-bold">
                            Akses aman untuk administrator perpustakaan
                        </p>

                    </div>

                </div>

            </div>


            <!-- COPYRIGHT -->
            <div class="text-center mt-6">

                <p class="text-xs font-bold text-slate-400">
                    © {{ date('Y') }} Perpustakaan Digital
                </p>

                <p class="text-[10px] font-semibold text-slate-400 mt-1">
                    Sistem Manajemen Perpustakaan
                </p>

            </div>

        </div>

    </div>


    <!-- SCRIPT -->
    <script>

        lucide.createIcons();

        function togglePassword() {

            const password =
                document.getElementById('password');

            const icon =
                document.getElementById('password-icon');

            if (password.type === 'password') {

                password.type = 'text';

                icon.setAttribute(
                    'data-lucide',
                    'eye-off'
                );

            } else {

                password.type = 'password';

                icon.setAttribute(
                    'data-lucide',
                    'eye'
                );

            }

            lucide.createIcons();
        }

    </script>

</body>
</html>