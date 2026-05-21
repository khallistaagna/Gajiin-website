<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- REMIX ICON -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet"/>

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

    <div class="max-w-7xl mx-auto p-4 md:p-6">

        <section class="grid lg:grid-cols-2 gap-10 mt-8 items-center">

            <!-- LEFT -->
            <div class="relative">

                <h1 class="anton text-[90px] md:text-[140px] leading-[0.9] uppercase">
                    Daftar
                    <br>
                    Sekarang!
                </h1>

                <p class="mt-6 text-xl max-w-lg text-black/70">
                    Buat akun Anda untuk mengelola penggajian karyawan dengan aman.
                </p>

                <!-- DECOR -->
                <div class="relative mt-16 h-[350px]">

                    <div class="absolute w-72 h-72 bg-pink-400 border-[5px] border-black rounded-[40px] rotate-6 shadow-[12px_12px_0px_#000]">
                    </div>

                    <div class="absolute top-10 left-20 w-72 h-72 bg-yellow-300 border-[5px] border-black rounded-[40px] -rotate-6 shadow-[12px_12px_0px_#000]">
                    </div>

                    <div class="absolute top-20 left-10 bg-white border-[4px] border-black rounded-3xl px-8 py-6 shadow-[8px_8px_0px_#000]">
                        <p class="text-2xl font-black">
                        </p>
                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="bg-white border-4 border-black rounded-[40px] p-8 md:p-10 relative">

                <!-- STICKER -->
                <div class="uppercase absolute -top-5 right-10 bg-pink-400 border-[3px] border-black px-6 py-3 rounded-2xl rotate-[8deg] font-black text-xl shadow-[5px_5px_0px_#000]">
                    Create Account
                </div>

                <h2 class="text-6xl font-black mt-10">
                    Register
                </h2>

                <p class="mt-4 mb-4 text-black/60 text-lg">
                    Buat Akun Penggajian Anda
                </p>

                <!-- FORM -->
                <form
                    method="POST"
                    action="{{ route('register') }}"
                    class="space-y-5"
                >

                    @csrf

                    <!-- NAME -->
                    <div>

                        <label class="block mb-2 font-semibold">
                            Nama Lengkap
                        </label>

                        <div >
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Masukkan nama Anda"
                                class="flex items-center border-2 border-black rounded-xl px-40 h-14 bg-white"
                            />

                        </div>

                        <x-input-error
                            :messages="$errors->get('name')"
                            class="mt-2"
                        />

                    </div>

                    <!-- EMAIL -->
                    <div>

                        <label class="block mb-2 font-semibold">
                            Alamat Email
                        </label>

                        <div>

                            

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="Masukkan email "
                                class="flex items-center border-2 border-black rounded-xl px-40 h-14 bg-white"
                            />

                        </div>

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />

                    </div>

                    <!-- PASSWORD -->
                    <div>

                        <label class="block mb-2 font-semibold">
                            Kata Sandi
                        </label>

                        <div >

                           

                            <input
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Masukkan kata sandi "
                                class="flex items-center border-2 border-black rounded-xl px-40 h-14 bg-white"
                            />

                            
                        </div>

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />

                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div>

                        <label class="block mb-2 font-semibold">
                            Konfirmasi Kata Sandi
                        </label>

                        <div >

                          

                            <input
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Konfirmasi kata sandi"
                                class="flex items-center border-2 border-black rounded-xl px-40 h-14 bg-white"
                            />

                        </div>

                    </div>

                    <!-- CHECKBOX -->
                    <div class="flex items-start gap-3 text-sm">

                        <input
                            type="checkbox"
                            required
                            class="mt-1 accent-pink-500"
                        />

                        <p class="text-black/70">
                            Saya setuju dengan Syarat & Ketentuan dan Kebijakan Privasi.
                        </p>

                    </div>

                    <!-- BUTTON -->
                    <button
                        type="submit"
                        class="w-full h-14 bg-black text-white rounded-xl font-bold text-lg hover:scale-[1.02] transition"
                    >
                        Buat Account
                    </button>

                    <!-- LOGIN -->
                    <p class="text-center text-black/70 text-sm">

                        Sudah punya akun?

                        <a
                            href="{{ route('login') }}"
                            class="font-bold text-pink-500 hover:text-black"
                        >
                            Login
                        </a>

                    </p>

                </form>

            </div>

        </section>

    </div>

</body>
</html>