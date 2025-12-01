<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Trash - Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card-shadow {
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Data Trash Kelas</h1>
                    <p class="text-gray-600">Kelas yang telah dihapus (soft delete)</p>
                </div>
                <a href="{{ route('kelas.index') }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Daftar Kelas
                </a>
            </div>
        </div>

        <!-- Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg p-4 card-shadow">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Total Kelas di Trash</p>
                        <p class="text-2xl font-bold">{{ $trashedKelas->count() }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-chalkboard-teacher text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 card-shadow">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Total Ruang Kelas</p>
                        <p class="text-2xl font-bold">{{ $trashedKelas->unique('ruang_kelas')->count() }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-door-open text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 card-shadow">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Wali Kelas</p>
                        <p class="text-2xl font-bold">{{ $trashedKelas->unique('wali_kelas')->count() }}</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-user-tie text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 card-shadow">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Total Siswa Terpengaruh</p>
                        <p class="text-2xl font-bold">{{ $trashedKelas->sum('siswa_count') }}</p>
                    </div>
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="fas fa-users text-red-600"></i>
                    </div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Tabel Data -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if($trashedKelas->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NO</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NAMA KELAS</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">RUANG KELAS</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">WALI KELAS</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">JUMLAH SISWA</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DIHAPUS PADA</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($trashedKelas as $index => $kelas)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-red-400 to-red-600 rounded-full flex items-center justify-center text-white font-semibold">
                                        {{ strtoupper(substr($kelas->nama_kelas, 0, 1)) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">{{ $kelas->nama_kelas }}</div>
                                        <div class="text-xs text-gray-500">Kelas</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="bg-blue-100 rounded-lg p-2">
                                        <i class="fas fa-door-open text-blue-600"></i>
                                    </div>
                                    <span class="ml-3 text-sm font-medium text-gray-900">{{ $kelas->ruang_kelas }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="bg-emerald-100 rounded-lg p-2">
                                        <i class="fas fa-user-tie text-emerald-600"></i>
                                    </div>
                                    <span class="ml-3 text-sm font-medium text-gray-900">{{ $kelas->wali_kelas }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="bg-purple-100 rounded-lg p-2">
                                        <i class="fas fa-users text-purple-600"></i>
                                    </div>
                                    <span class="ml-3 text-sm font-medium text-gray-900">
                                        {{ $kelas->siswa_count ?? 0 }} Siswa
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex items-center">
                                    <div class="bg-gray-100 rounded-lg p-2">
                                        <i class="fas fa-calendar-times text-gray-600"></i>
                                    </div>
                                    <span class="ml-3">
                                        {{ $kelas->deleted_at->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2">
                                    <form action="{{ route('kelas.restore', $kelas->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-lg flex items-center gap-2 transition duration-200"
                                            onclick="return confirm('Kembalikan kelas {{ $kelas->nama_kelas }}?')">
                                            <i class="fas fa-undo"></i>
                                            <span>Restore</span>
                                        </button>
                                    </form>
                                    <form action="{{ route('kelas.force-delete', $kelas->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg flex items-center gap-2 transition duration-200"
                                            onclick="return confirm('Hapus PERMANEN kelas {{ $kelas->nama_kelas }}? Tindakan ini tidak dapat dibatalkan!')">
                                            <i class="fas fa-trash"></i>
                                            <span>Hapus Permanen</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Footer Tabel -->
            <div class="bg-gray-50 px-6 py-4 flex flex-col md:flex-row items-center justify-between border-t border-gray-200">
                <div class="text-sm text-gray-600 mb-2 md:mb-0">
                    <i class="fas fa-info-circle mr-1"></i>
                    Menampilkan <span class="font-semibold">{{ $trashedKelas->count() }}</span> kelas di trash
                </div>
                <div class="text-sm text-gray-600">
                    Total <span class="font-semibold">{{ $trashedKelas->count() }}</span> data
                </div>
            </div>
            @else
            <div class="text-center py-12">
                <div class="bg-gray-100 rounded-full p-8 mx-auto w-32 h-32 flex items-center justify-center mb-4">
                    <i class="fas fa-trash text-4xl text-gray-300"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada data di trash</h3>
                <p class="text-gray-500 mb-6">Semua data kelas aktif atau belum ada yang dihapus</p>
                <a href="{{ route('kelas.index') }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg inline-flex items-center gap-2 transition duration-200">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Daftar Kelas
                </a>
            </div>
            @endif
        </div>

        <div class="mt-6 bg-white rounded-lg p-6 card-shadow">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-500 text-xl mt-1"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Informasi Trash</h3>
                    <div class="text-sm text-blue-700 space-y-2">
                        <p class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-1"></i>
                            <span><strong>Restore:</strong> Mengembalikan kelas ke daftar aktif beserta semua data siswa yang terkait</span>
                        </p>
                        <p class="flex items-start gap-2">
                            <i class="fas fa-exclamation-triangle text-red-500 mt-1"></i>
                            <span><strong>Hapus Permanen:</strong> Menghapus kelas dan semua data siswa secara permanen dari database. Tindakan ini tidak dapat dibatalkan!</span>
                        </p>
                        <p class="flex items-start gap-2">
                            <i class="fas fa-clock text-orange-500 mt-1"></i>
                            <span>Data di trash akan disimpan sampai Anda memutuskan untuk mengembalikan atau menghapusnya secara permanen</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.bg-green-100, .bg-red-100');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            });
        });
    </script>
</body>
</html>
