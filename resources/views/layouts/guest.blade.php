<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>BananaMart - Login</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-[Poppins] bg-gradient-to-br from-green-500 via-green-400 to-yellow-300">

    <div class="min-h-screen flex items-center justify-center px-4">

        <div class="w-full max-w-md">

            <div class="bg-white rounded-3xl shadow-2xl p-8">

                <div class="text-center mb-8">

                    <div class="text-6xl mb-2">
                        🍌
                    </div>

                    <h1 class="text-3xl font-bold text-green-700">
                        BananaMart
                    </h1>

                    <p class="text-gray-500 mt-2 text-sm">
                        Sistem Informasi Persediaan Barang
                    </p>

                </div>

                {{ $slot }}

            </div>

            <p class="text-center text-white text-sm mt-6">
                © {{ date('Y') }} BananaMart • Web Inventori Persediaan Barang
            </p>

        </div>

    </div>

</body>
</html>