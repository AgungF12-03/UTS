<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="p-8">

    <div class="bg-green-600 text-white p-8 rounded-3xl shadow-lg mb-8">
        <h1 class="text-4xl font-bold">
            Dashboard Dosen Pembimbing
        </h1>

        <p class="mt-2">
            Selamat datang, {{ Auth::user()->name }}
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white p-6 rounded-2xl shadow">
            <h3 class="text-xl font-bold">Mahasiswa Bimbingan</h3>
            <p class="text-5xl mt-4 text-green-600 font-bold">18</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h3 class="text-xl font-bold">Laporan Masuk</h3>
            <p class="text-5xl mt-4 text-blue-600 font-bold">9</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h3 class="text-xl font-bold">Penilaian</h3>
            <p class="text-5xl mt-4 text-orange-500 font-bold">14</p>
        </div>

    </div>

</div>

</body>
</html>
