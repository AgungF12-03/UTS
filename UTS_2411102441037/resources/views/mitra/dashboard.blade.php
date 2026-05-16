<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mitra</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="p-8">

    <div class="bg-purple-600 text-white p-8 rounded-3xl shadow-lg mb-8">
        <h1 class="text-4xl font-bold">
            Dashboard Mitra Perusahaan
        </h1>

        <p class="mt-2">
            Selamat datang, {{ Auth::user()->name }}
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-2xl font-bold mb-3">
                Pengajuan Masuk
            </h2>

            <p class="text-5xl text-purple-600 font-bold">12</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-2xl font-bold mb-3">
                Mahasiswa Aktif
            </h2>

            <p class="text-5xl text-green-600 font-bold">7</p>
        </div>

    </div>

</div>

</body>
</html>
