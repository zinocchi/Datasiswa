<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - {{ $kelasModel->nama_kelas ?? 'Kelas' }}</title>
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
        }
    </style>
</head>

<body class="min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-7xl">

        <!-- Clean Minimalist Header -->
        <div class="mb-8 animate-slide-up">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <a href="{{ route('kelas.index') }}"
                            class="text-gray-400 hover:text-gray-600 transition-colors">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <div class="h-8 w-px bg-gray-300"></div>
                        <span class="text-sm text-gray-500 font-medium">Kelas
                            {{ $kelasModel->nama_kelas ?? 'Tidak Diketahui' }}</span>
                    </div>
                    <h1 class="text-4xl font-bold text-gray-900 tracking-tight">Data Siswa</h1>
                </div>
                <a href="{{ route('students.create', $kelasModel->nama_kelas) }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl flex items-center gap-3 transition-all duration-200 shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 font-medium">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Siswa</span>
                </a>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="glass-effect rounded-2xl p-5 stat-card shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium mb-1">Total Siswa</p>
                            <p class="text-3xl font-bold text-gray-900" id="totalStudents">{{ $students->count() }}</p>
                        </div>
                        <div class="bg-indigo-100 rounded-2xl p-4">
                            <i class="fas fa-users text-2xl text-indigo-600"></i>
                        </div>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-5 stat-card shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium mb-1">Laki-laki</p>
                            <p class="text-3xl font-bold text-gray-900">
                                @php
                                    $maleCount = $students->where('jenis_kelamin', 'L')->count();
                                    echo $maleCount;
                                @endphp
                            </p>
                        </div>
                        <div class="bg-blue-100 rounded-2xl p-4">
                            <i class="fas fa-mars text-2xl text-blue-600"></i>
                        </div>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-5 stat-card shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium mb-1">Perempuan</p>
                            <p class="text-3xl font-bold text-gray-900">
                                @php
                                    $femaleCount = $students->where('jenis_kelamin', 'P')->count();
                                    echo $femaleCount;
                                @endphp
                            </p>
                        </div>
                        <div class="bg-pink-100 rounded-2xl p-4">
                            <i class="fas fa-venus text-2xl text-pink-600"></i>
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
                        placeholder="Cari berdasarkan NIS, nama, atau jenis kelamin...">
                    <div id="searchResultInfo"
                        class="absolute inset-y-0 right-0 pr-5 flex items-center text-sm text-gray-500 hidden">
                        <span id="visibleCount" class="font-semibold text-indigo-600">0</span>
                        <span class="mx-1">/</span>
                        <span>{{ $students->count() }}</span>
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
                                NIS
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Nama Lengkap
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Jenis Kelamin
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Kelas
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody id="studentTableBody" class="bg-white divide-y divide-gray-100">
                        @forelse($students as $student)
                            <tr class="table-row-hover" data-student-row>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-semibold text-gray-900">{{ $student->nis }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-indigo-400 to-indigo-600 rounded-full flex items-center justify-center text-white font-semibold">
                                            {{ strtoupper(substr($student->nama_lengkap, 0, 1)) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">
                                                {{ $student->nama_lengkap }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($student->jenis_kelamin == 'L')
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                            <i class="fas fa-mars mr-1.5"></i>
                                            Laki-laki
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-pink-100 text-pink-700">
                                            <i class="fas fa-venus mr-1.5"></i>
                                            Perempuan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $student->kelas->nama_kelas ?? 'Tidak Diketahui' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex gap-2">
                                        <a href="{{ route('students.detail', $student) }}"
                                            class="bg-blue-500 hover:bg-blue-600 text-white p-2.5 rounded-lg transition-all duration-200 btn-action"
                                            title="Lihat Detail">
                                            <i class="fas fa-eye text-sm"></i>
                                        </a>
                                        <a href="{{ route('students.edit', $student) }}"
                                            class="bg-amber-500 hover:bg-amber-600 text-white p-2.5 rounded-lg transition-all duration-200 btn-action"
                                            title="Edit">
                                            <i class="fas fa-pen text-sm"></i>
                                        </a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition duration-200"
                                                title="Hapus"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa {{ $student->nama_lengkap }}?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="noDataRow">
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="bg-gray-100 rounded-full p-8 mb-4">
                                            <i class="fas fa-users text-5xl text-gray-300"></i>
                                        </div>
                                        <p class="text-lg font-semibold text-gray-900 mb-1">Belum ada data siswa</p>
                                        <p class="text-sm text-gray-500">Tambahkan siswa baru untuk memulai</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide alerts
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
            const tableBody = document.getElementById('studentTableBody');
            const searchResultInfo = document.getElementById('searchResultInfo');
            const visibleCountSpan = document.getElementById('visibleCount');
            const rows = tableBody.querySelectorAll('[data-student-row]');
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

                // Show/hide search result info
                if (searchTerm === '') {
                    searchResultInfo.classList.add('hidden');
                } else {
                    searchResultInfo.classList.remove('hidden');
                    visibleCountSpan.textContent = visibleCount;
                }

                // Show no results message
                const noDataRow = document.getElementById('noDataRow');
                if (visibleCount === 0 && totalRows > 0) {
                    if (!document.getElementById('noSearchResults')) {
                        const noResultsRow = document.createElement('tr');
                        noResultsRow.id = 'noSearchResults';
                        noResultsRow.innerHTML = `
                            <td colspan="5" class="px-6 py-20 text-center">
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
        });
    </script>
</body>

</html>
