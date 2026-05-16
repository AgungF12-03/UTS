<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="p-8">

    <div class="bg-gradient-to-r from-blue-600 to-cyan-500 text-white p-8 rounded-3xl shadow-lg">
        <h1 class="text-4xl font-bold mb-3">
            Dashboard Mahasiswa
        </h1>

        <p class="text-lg">
            Selamat datang, {{ Auth::user()->name }}
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-2xl font-bold mb-4">Pengajuan Magang</h2>

            <p class="text-gray-600 mb-6">
                Ajukan magang ke perusahaan mitra.
            </p>

            <button class="bg-blue-600 text-white px-5 py-3 rounded-xl">
                Ajukan Sekarang
            </button>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-2xl font-bold mb-4">Status Pengajuan</h2>

            <div class="bg-yellow-100 text-yellow-700 px-4 py-3 rounded-lg inline-block">
                Menunggu Persetujuan
            </div>
        </div>

    </div>

</div>

</body>
</html>
