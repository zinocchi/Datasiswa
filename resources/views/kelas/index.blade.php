<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kelas - SMK Negeri 4 Kota Tangerang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .animate-slide-up {
            animation: slideUp 0.5s ease-out;
        }

        .animate-fade-in {
            animation: fadeIn 0.4s ease-out;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .search-input:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.15);
        }

        .table-row-hover {
            transition: all 0.2s ease;
        }

        .table-row-hover:hover {
            background: linear-gradient(90deg, rgba(239, 246, 255, 0.6) 0%, rgba(243, 244, 246, 0.6) 100%);
        }

        .btn-action {
            transition: all 0.2s ease;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Fix untuk modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 0;
            max-width: 400px;
            width: 90%;
            animation: modalAppear 0.3s ease-out;
        }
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
                        @php
                            $trashedCount = \App\Models\Kelas::onlyTrashed()->count();
                        @endphp
                        @if ($trashedCount > 0)
                            <span
                                class="bg-amber-700 text-white px-2 py-1 rounded-full text-xs font-bold min-w-6 h-6 flex items-center justify-center">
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

            <!-- Stats Cards -->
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
                                {{ $trashedCount }}
                            </p>
                        </div>
                        <div class="bg-amber-100 rounded-2xl p-4">
                            <i class="fas fa-trash text-2xl text-amber-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Bar - Clean Design -->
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

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="mb-6 animate-fade-in">
                <div
                    class="glass-effect border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-xl shadow-sm flex items-center gap-3">
                    <div class="bg-green-100 rounded-full p-2">
                        <i class="fas fa-check text-green-600"></i>
                    </div>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 animate-fade-in">
                <div
                    class="glass-effect border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-xl shadow-sm flex items-center gap-3">
                    <div class="bg-red-100 rounded-full p-2">
                        <i class="fas fa-times text-red-600"></i>
                    </div>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif
        @if (isset($error))
            <div class="mb-6 animate-fade-in">
                <div
                    class="glass-effect border-l-4 border-yellow-500 text-yellow-700 px-6 py-4 rounded-xl shadow-sm flex items-center gap-3">
                    <div class="bg-yellow-100 rounded-full p-2">
                        <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                    </div>
                    <span class="font-medium">{{ $error }}</span>
                </div>
            </div>
        @endif

        <!-- Table Card - Ultra Clean -->
        <div class="glass-effect rounded-2xl shadow-sm overflow-hidden animate-fade-in border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                No
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Nama Kelas
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Ruang Kelas
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Wali Kelas
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Jumlah Siswa
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody id="kelasTableBody" class="bg-white divide-y divide-gray-100">
                        @forelse($semuaKelas as $index => $kelas)
                            <tr class="table-row-hover" data-kelas-row>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-semibold text-gray-900">{{ $index + 1 }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-indigo-400 to-indigo-600 rounded-full flex items-center justify-center text-white font-semibold">
                                            {{ strtoupper(substr($kelas->nama_kelas, 0, 1)) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $kelas->nama_kelas }}
                                            </div>
                                            <div class="text-xs text-gray-500">Kelas</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="bg-blue-100 rounded-lg p-2">
                                            <i class="fas fa-door-open text-blue-600"></i>
                                        </div>
                                        <span
                                            class="ml-3 text-sm font-medium text-gray-900">{{ $kelas->ruang_kelas }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="bg-emerald-100 rounded-lg p-2">
                                            <i class="fas fa-user-tie text-emerald-600"></i>
                                        </div>
                                        <span
                                            class="ml-3 text-sm font-medium text-gray-900">{{ $kelas->wali_kelas }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="bg-purple-100 rounded-lg p-2">
                                            <i class="fas fa-users text-purple-600"></i>
                                        </div>
                                        <span
                                            class="ml-3 text-sm font-medium text-gray-900">{{ $kelas->siswa->count() }}
                                            Siswa</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex gap-2">
                                        <a href="{{ route('students.index', $kelas->nama_kelas) }}"
                                            class="bg-emerald-500 hover:bg-emerald-600 text-white p-2.5 rounded-lg transition-all duration-200 btn-action"
                                            title="Lihat Siswa">
                                            <i class="fas fa-users text-sm"></i>
                                        </a>
                                        <a href="{{ route('kelas.edit', $kelas) }}"
                                            class="bg-amber-500 hover:bg-amber-600 text-white p-2.5 rounded-lg transition-all duration-200 btn-action"
                                            title="Edit Kelas">
                                            <i class="fas fa-pen text-sm"></i>
                                        </a>
                                        <form action="{{ route('kelas.destroy', $kelas) }}" method="POST"
                                            class="inline" id="deleteForm{{ $kelas->id }}">
                                            @csrf
                                            <input type="hidden" name="delete_type"
                                                id="deleteType{{ $kelas->id }}" value="">
                                            ...
                                        </form>
                                        <input type="hidden" name="delete_type" id="deleteType{{ $kelas->id }}"
                                            value="">

                                        <button type="button"
                                            class="bg-red-500 hover:bg-red-600 text-white p-2.5 rounded-lg transition-all duration-200 btn-action"
                                            title="Hapus Kelas"
                                            onclick="showDeleteOptions({{ $kelas->id }}, '{{ addslashes($kelas->nama_kelas) }}')">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="noDataRow">
                                <td colspan="6" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="bg-gray-100 rounded-full p-8 mb-4">
                                            <i class="fas fa-chalkboard-teacher text-5xl text-gray-300"></i>
                                        </div>
                                        <p class="text-lg font-semibold text-gray-900 mb-1">Belum ada data kelas</p>
                                        <p class="text-sm text-gray-500 mb-4">Tambahkan kelas baru untuk memulai</p>
                                        <a href="{{ route('kelas.create') }}"
                                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl flex items-center gap-2 transition-all duration-200 shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 font-medium">
                                            <i class="fas fa-plus"></i>
                                            <span>Tambah Kelas Pertama</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($semuaKelas->count() > 0)
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            <i class="fas fa-info-circle mr-1"></i>
                            Menampilkan <span class="font-semibold">{{ $semuaKelas->count() }}</span> kelas
                        </div>
                        <div class="text-sm text-gray-600">
                            Total <span class="font-semibold">{{ $semuaKelas->count() }}</span> data
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="mt-6 glass-effect rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Butuh bantuan?</h3>
                    <p class="text-sm text-gray-600">Kelola data kelas dengan mudah menggunakan fitur-fitur yang
                        tersedia</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('kelas.create') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-all duration-200">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Kelas</span>
                    </a>
                    <a href="{{ route('kelas.trash') }}"
                        class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-all duration-200">
                        <i class="fas fa-trash-restore"></i>
                        <span>Kelola Trash</span>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div id="globalDeleteModal" class="modal-overlay">
        <div class="modal-content">
            <div class="p-6">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Hapus Kelas</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Apa yang ingin Anda lakukan dengan kelas <span class="font-semibold"
                            id="classNameText"></span>?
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
                        <p>• <span class="text-yellow-600">Soft Delete</span>: Data dipindahkan ke trash dan bisa
                            dikembalikan</p>
                        <p>• <span class="text-red-600">Hard Delete</span>: Data dihapus permanen beserta semua siswa
                        </p>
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
        // Variabel global untuk menyimpan data kelas yang akan dihapus
        let currentKelasId = null;
        let currentKelasName = '';

        // Fungsi untuk menampilkan modal delete
        function showDeleteOptions(kelasId, kelasName) {
            currentKelasId = kelasId;
            currentKelasName = kelasName;

            // Update teks di modal
            document.getElementById('classNameText').textContent = kelasName;

            // Tampilkan modal
            document.getElementById('globalDeleteModal').classList.add('active');
        }

        // Fungsi untuk menyembunyikan modal
        function hideDeleteModal() {
            document.getElementById('globalDeleteModal').classList.remove('active');
            currentKelasId = null;
            currentKelasName = '';
        }

        // Fungsi untuk konfirmasi delete
        function confirmDelete(deleteType) {
            if (!currentKelasId) return;

            const deleteTypeInput = document.getElementById('deleteType' + currentKelasId);
            const form = document.getElementById('deleteForm' + currentKelasId);

            let confirmMessage = '';

            if (deleteType === 'soft') {
                confirmMessage = 'Apakah Anda yakin ingin memindahkan kelas "' + currentKelasName +
                    '" ke trash? Data bisa dikembalikan nanti.';
            } else {
                confirmMessage = 'Apakah Anda yakin ingin menghapus PERMANEN kelas "' + currentKelasName +
                    '" beserta semua data siswa? Tindakan ini tidak dapat dibatalkan!';
            }

            if (confirm(confirmMessage)) {
                deleteTypeInput.value = deleteType;
                form.submit();
            } else {
                hideDeleteModal();
            }
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Alert auto-hide
            const alerts = document.querySelectorAll('.border-l-4');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'all 0.5s ease';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateX(100%)';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            });

            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const tableBody = document.getElementById('kelasTableBody');
            const searchResultInfo = document.getElementById('searchResultInfo');
            const visibleCountSpan = document.getElementById('visibleCount');
            const rows = tableBody.querySelectorAll('[data-kelas-row]');
            const totalRows = rows.length;

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                let visibleCount = 0;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                if (searchTerm === '') {
                    searchResultInfo.classList.add('hidden');
                } else {
                    searchResultInfo.classList.remove('hidden');
                    visibleCountSpan.textContent = visibleCount;
                }

                const noDataRow = document.getElementById('noDataRow');
                if (visibleCount === 0 && totalRows > 0) {
                    if (!document.getElementById('noSearchResults')) {
                        const noResultsRow = document.createElement('tr');
                        noResultsRow.id = 'noSearchResults';
                        noResultsRow.innerHTML = `
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="bg-gray-100 rounded-full p-8 mb-4">
                                        <i class="fas fa-search text-5xl text-gray-300"></i>
                                    </div>
                                    <p class="text-lg font-semibold text-gray-900 mb-1">Tidak ditemukan</p>
                                    <p class="text-sm text-gray-500">Coba kata kunci lain</p>
                                </div>
                            </td>
                        `;
                        tableBody.appendChild(noResultsRow);
                    }
                } else {
                    const noResultsRow = document.getElementById('noSearchResults');
                    if (noResultsRow) {
                        noResultsRow.remove();
                    }
                }
            });

            // Modal event listeners
            document.getElementById('softDeleteBtn').addEventListener('click', function() {
                confirmDelete('soft');
            });

            document.getElementById('hardDeleteBtn').addEventListener('click', function() {
                confirmDelete('hard');
            });

            document.getElementById('cancelDeleteBtn').addEventListener('click', hideDeleteModal);

            // Close modal when clicking outside
            document.getElementById('globalDeleteModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    hideDeleteModal();
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideDeleteModal();
                }
            });
        });
    </script>
</body>

</html>
