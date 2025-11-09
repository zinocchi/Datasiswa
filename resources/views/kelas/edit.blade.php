<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas - {{ $kelas->nama_kelas }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <div class="flex items-center mb-8">
            <a href="{{ route('kelas.index') }}" class="text-blue-500 hover:text-blue-700 mr-4 transition duration-200">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Edit Kelas</h1>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('kelas.update', $kelas) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="nama_kelas" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Kelas <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_kelas" name="nama_kelas"
                        value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                        placeholder="Contoh: XI RPL 1" required>
                    <p class="mt-1 text-sm text-gray-500">Masukkan nama kelas (unik)</p>
                </div>

                <div class="mb-6">
                    <label for="ruang_kelas" class="block text-sm font-medium text-gray-700 mb-2">
                        Ruangan Kelas <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="ruang_kelas" name="ruang_kelas"
                        value="{{ old('ruang_kelas', $kelas->ruang_kelas) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                        placeholder="Contoh: Ruangan 31" required>
                    <p class="mt-1 text-sm text-gray-500">Masukkan ruangan</p>
                </div>

                <div class="mb-6">
                    <label for="wali_kelas" class="block text-sm font-medium text-gray-700 mb-2">
                        Wali Kelas <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="wali_kelas" name="wali_kelas"
                        value="{{ old('wali_kelas', $kelas->wali_kelas) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                        placeholder="Contoh: Bu Siti Rahayu" required>
                    <p class="mt-1 text-sm text-gray-500">Masukkan nama wali kelas</p>
                </div>

                <div class="flex justify-end space-x-4 pt-4">
                    <a href="{{ route('kelas.index', $kelas) }}"
                        class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200 font-medium">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition duration-200 font-medium">
                        <i class="fas fa-save mr-2"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
