<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menjadi Mitra</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10 px-4">

    <div class="max-w-xl mx-auto bg-white rounded-xl shadow-md p-6">

        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Pendaftaran Mitra
        </h1>

        <p class="text-gray-500 mb-6">
            Lengkapi informasi toko untuk mulai bergabung sebagai mitra Jajanan Daerah.
        </p>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($alreadyRegistered)

            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <h2 class="font-semibold text-green-700">
                    Kamu sudah terdaftar sebagai mitra!
                </h2>
                <p class="text-green-600 text-sm mt-1">
                    Profil mitra kamu sudah aktif.
                </p>
            </div>

        @else

            <form action="{{ route('mitra.register.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block font-medium mb-2" for="nama_mitra">
                        Nama Toko
                    </label>
                    <input
                        type="text"
                        id="nama_mitra"
                        name="nama_mitra"
                        value="{{ old('nama_mitra') }}"
                        class="w-full border rounded-lg p-3"
                        placeholder="Masukkan nama toko"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block font-medium mb-2" for="alamat_mitra">
                        Alamat Toko
                    </label>
                    <textarea
                        id="alamat_mitra"
                        name="alamat_mitra"
                        rows="4"
                        class="w-full border rounded-lg p-3"
                        placeholder="Masukkan alamat lengkap toko"
                        required
                    >{{ old('alamat_mitra') }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block font-medium mb-2" for="nomor_telepon">
                        Nomor Telepon
                    </label>
                    <input
                        type="text"
                        id="nomor_telepon"
                        name="nomor_telepon"
                        value="{{ old('nomor_telepon') }}"
                        class="w-full border rounded-lg p-3"
                        placeholder="Contoh: 081234567890"
                        maxlength="20"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg"
                >
                    Daftar Menjadi Mitra
                </button>
            </form>

        @endif

        <a href="{{ url('/') }}"
           class="block text-center text-gray-500 mt-5 hover:underline">
            Kembali ke Beranda
        </a>

    </div>

</body>
</html>
