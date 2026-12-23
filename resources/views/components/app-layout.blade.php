<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Layout sederhana yang dipakai halaman pengelolaan paket bundling. --}}
    <title>Jajanan Nusantara - Paket Bundling</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans antialiased">
    <nav class="bg-green-700 text-white px-6 py-4 shadow">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="{{ route('bundles.index') }}" class="font-bold text-lg">Jajanan Nusantara</a>
            <div class="space-x-4 text-sm">
                {{-- Navigasi kembali ke daftar paket milik Mitra. --}}
                <a href="{{ route('bundles.index') }}" class="hover:underline">Paket Bundling</a>
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>
</body>

</html>
