<!DOCTYPE html>
<html lang="id">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <aside class="w-64 bg-blue-900 text-white p-6">
        <h1 class="text-2xl font-bold mb-8">SIPMAG ADMIN</h1>

        <ul class="space-y-4">
            <li><a href="#" class="hover:text-yellow-300">Dashboard</a></li>
            <li><a href="#" class="hover:text-yellow-300">Data Mahasiswa</a></li>
            <li><a href="#" class="hover:text-yellow-300">Data Dosen</a></li>
            <li><a href="#" class="hover:text-yellow-300">Data Mitra</a></li>
            <li><a href="#" class="hover:text-yellow-300">Laporan</a></li>
        </ul>
    </aside>

    <main class="flex-1 p-8">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Dashboard Admin</h2>
                <p class="text-gray-500">Selamat datang, {{ Auth::user()->name }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-500 text-white px-4 py-2 rounded-lg">
                    Logout
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-2xl shadow">
                <h3 class="text-xl font-semibold">Mahasiswa</h3>
                <p class="text-4xl font-bold mt-4 text-blue-600">120</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow">
                <h3 class="text-xl font-semibold">Mitra</h3>
                <p class="text-4xl font-bold mt-4 text-green-600">25</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow">
                <h3 class="text-xl font-semibold">Pengajuan</h3>
                <p class="text-4xl font-bold mt-4 text-orange-500">58</p>
            </div>

        </div>

    </main>

</div>

</body>
</html>
