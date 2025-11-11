<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ... styles yang sama seperti sebelumnya ... */
    </style>
</head>
<body class="min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-7xl">

        <!-- Clean Minimalist Header -->
        <div class="mb-8 animate-slide-up">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 tracking-tight mb-2">Daftar Kelas</h1>
                    <p class="text-gray-500 font-medium">SMK Negeri 4 Kota Tangerang</p>
                </div>
                <div class="flex gap-3">
                    <!-- Tombol Trash -->
                    <a href="{{ route('kelas.trash') }}"
                        class="bg-amber-500 hover:bg-amber-600 text-white px-6 py-3 rounded-xl flex items-center gap-3 transition-all duration-200 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40 font-medium">
                        <i class="fas fa-trash-restore"></i>
                        <span>Lihat Trash</span>
                        @if($trashedCount = \App\Models\Kelas::onlyTrashed()->count())
                            <span class="bg-amber-700 text-white px-2 py-1 rounded-full text-xs font-bold">
                                {{ $trashedCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Tombol Tambah Kelas -->
                    <a href="{{ route('kelas.create') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl flex items-center gap-3 transition-all duration-200 shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 font-medium">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Kelas</span>
                    </a>
                </div>
            </div>

            <!-- Stats Cards - Tambah card untuk trash -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="glass-effect rounded-2xl p-5 stat-card shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium mb-1">Total Kelas</p>
                            <p class="text-3xl font-bold text-gray-900" id="totalKelas">{{ $semuaKelas->count() }}</p>
                        </div>
                        <div class="bg-indigo-100 rounded-2xl p-4">
                            <i class="fas fa-chalkboard-teacher text-2xl text-indigo-600"></i>
                        </div>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-5 stat-card shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium mb-1">Total Ruang Kelas</p>
                            <p class="text-3xl font-bold text-gray-900">
                                {{ $semuaKelas->unique('ruang_kelas')->count() }}
                            </p>
                        </div>
                        <div class="bg-blue-100 rounded-2xl p-4">
                            <i class="fas fa-door-open text-2xl text-blue-600"></i>
                        </div>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-5 stat-card shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium mb-1">Wali Kelas</p>
                            <p class="text-3xl font-bold text-gray-900">
                                {{ $semuaKelas->unique('wali_kelas')->count() }}
                            </p>
                        </div>
                        <div class="bg-emerald-100 rounded-2xl p-4">
                            <i class="fas fa-user-tie text-2xl text-emerald-600"></i>
                        </div>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-5 stat-card shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium mb-1">Di Trash</p>
                            <p class="text-3xl font-bold text-gray-900">
                                {{ \App\Models\Kelas::onlyTrashed()->count() }}
                            </p>
                        </div>
                        <div class="bg-amber-100 rounded-2xl p-4">
                            <i class="fas fa-trash text-2xl text-amber-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="glass-effect rounded-2xl p-4 shadow-sm border border-gray-100">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" id="searchInput"
                        class="search-input w-full pl-14 pr-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 placeholder-gray-400"
                        placeholder="Cari berdasarkan nama kelas, ruang kelas, atau wali kelas...">
                    <div id="searchResultInfo"
                        class="absolute inset-y-0 right-0 pr-5 flex items-center text-sm text-gray-500 hidden">
                        <span id="visibleCount" class="font-semibold text-indigo-600">0</span>
                        <span class="mx-1">/</span>
                        <span>{{ $semuaKelas->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ... sisa kode view yang sama ... -->

    </div>

    <!-- Global Delete Modal -->
    <div id="globalDeleteModal" class="modal-overlay">
        <div class="modal-content">
            <div class="p-6">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Hapus Kelas</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Apa yang ingin Anda lakukan dengan kelas <span class="font-semibold" id="classNameText"></span>?
                    </p>

                    <div class="space-y-3 mb-4">
                        <button type="button" id="softDeleteBtn"
                            class="w-full bg-yellow-500 hover:bg-yellow-600 text-white py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition duration-200 font-medium">
                            <i class="fas fa-archive"></i>
                            <span>Soft Delete (Masukkan ke Trash)</span>
                        </button>

                        <button type="button" id="hardDeleteBtn"
                            class="w-full bg-red-600 hover:bg-red-700 text-white py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition duration-200 font-medium">
                            <i class="fas fa-trash"></i>
                            <span>Hard Delete (Hapus Permanen)</span>
                        </button>
                    </div>

                    <div class="text-xs text-gray-500 text-left bg-gray-50 p-3 rounded-lg mb-4">
                        <p class="font-semibold mb-1">Keterangan:</p>
                        <p>• <span class="text-yellow-600">Soft Delete</span>: Data dipindahkan ke trash dan bisa dikembalikan</p>
                        <p>• <span class="text-red-600">Hard Delete</span>: Data dihapus permanen beserta semua siswa</p>
                    </div>

                    <button type="button" id="cancelDeleteBtn"
                        class="w-full bg-gray-300 hover:bg-gray-400 text-gray-800 py-2.5 px-4 rounded-lg transition duration-200 font-medium">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ... JavaScript code yang sama seperti sebelumnya ...
    </script>
</body>
</html>
