<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .anton {
            font-family: 'Anton', sans-serif;
        }

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-[#f7f5f2] text-black overflow-x-hidden">

    <div class="min-h-screen flex items-center justify-center px-6">

        <div class="max-w-7xl w-full">

            <section class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- LEFT -->
                <div>

                    <h1 class="anton text-[90px] md:text-[140px] leading-[0.9] uppercase">
                        Selamat
                        <br>
                        Datang!
                    </h1>

                    <p class="mt-6 text-xl max-w-lg text-black/70">
                        Masuk ke akun Gajiin Anda dan lanjutkan perjalanan Anda.
                    </p>

                    <!-- DECOR -->
                    <div class="relative mt-16 h-[350px]">

                        <div class="absolute w-72 h-72 bg-pink-400 border-[5px] border-black rounded-[40px] rotate-6 shadow-[12px_12px_0px_#000]">
                        </div>

                        <div class="absolute top-10 left-20 w-72 h-72 bg-yellow-300 border-[5px] border-black rounded-[40px] -rotate-6 shadow-[12px_12px_0px_#000]">
                        </div>

                        <div class="absolute top-20 left-10 bg-white border-[4px] border-black rounded-3xl px-8 py-6 shadow-[8px_8px_0px_#000]">
                            <p class="text-2xl font-black">
                                
                                <br>
                               
                            </p>
                        </div>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="bg-white border-4 border-black rounded-[40px] p-10 relative">

                    <!-- STICKER -->
                    <div class="absolute -top-5 right-10 bg-pink-400 border-[3px] border-black px-6 py-3 rounded-2xl rotate-[8deg] font-black text-xl shadow-[5px_5px_0px_#000]">
                        LET'S GO!
                    </div>

                    <h2 class="text-7xl font-black mt-10">
                        Login
                    </h2>

                    <p class="mt-4 text-black/60 text-lg">
                        Masuk untuk mengelola penggajian karyawan.
                    </p>

                    <!-- SESSION STATUS -->
                    <x-auth-session-status
                        class="mt-4"
                        :status="session('status')"
                    />

                    <!-- FORM -->
                    <form
                        method="POST"
                        action="{{ route('login') }}"
                        class="mt-10 space-y-6"
                    >

                        @csrf

                        <!-- EMAIL -->
                        <div>

                            <label
                                for="email"
                                class="font-bold block mb-3"
                            >
                                Alamat Email
                            </label>

                            <div class="">

                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Masukkan email Anda"
                                    class="w-full outline-none bg-transparent"
                                >

                            </div>

                            <x-input-error
                                :messages="$errors->get('email')"
                                class="mt-2"
                            />

                        </div>

                        <!-- PASSWORD -->
                        <div>

                            <label
                                for="password"
                                class="font-bold block mb-3"
                            >
                                Kata Sandi
                            </label>

                            <div class="">

                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi Anda"
                                    class="w-full outline-none bg-transparent"
                                >

                            </div>

                            <x-input-error
                                :messages="$errors->get('password')"
                                class="mt-2"
                            />

                            <div class="flex items-center justify-between mt-3">

                                <label
                                    for="remember_me"
                                    class="flex items-center gap-2"
                                >

                                    <input
                                        id="remember_me"
                                        type="checkbox"
                                        name="remember"
                                        class="rounded border-black"
                                    >

                                    <span class="text-sm text-black/70">
                                        Remember me
                                    </span>

                                </label>

                                @if (Route::has('password.request'))
                                    <a
                                        href="{{ route('password.request') }}"
                                        class="text-pink-500 font-semibold hover:text-black transition"
                                    >
                                        Lupa Kata Sandi
                                    </a>
                                @endif

                            </div>

                        </div>

                        <!-- BUTTON -->
                        <button
                            type="submit"
                            class="w-full h-16 bg-black text-white rounded-2xl border-[3px] border-black font-black text-xl hover:-translate-y-1 transition"
                        >
                            Log In →
                        </button>

                    </form>

                </div>

            </section>

        </div>

    </div>

</body>
</html>