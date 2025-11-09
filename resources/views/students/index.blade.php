<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - {{ $kelasModel->nama_kelas ?? 'Kelas' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-600 px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Data Siswa</h1>
                        <p class="text-blue-100 mt-1">Kelas: {{ $kelasModel->nama_kelas ?? 'Tidak Diketahui' }}</p>
                    </div>
                    <a href="{{ route('students.create', $kelasModel->nama_kelas) }}"
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition duration-200">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Siswa</span>
                    </a>
                </div>
            </div>

            <div class="px-6 py-4">
                @if (session('success'))
                    <div
                        class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center">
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
            </div>

            <div class="px-6 py-4">
                @if (isset($error))
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        {{ $error }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th
                                    class="px-6 py-3 border-b-2 border-gray-300 text-left text-sm font-semibold text-gray-700">
                                    NIS
                                </th>
                                <th
                                    class="px-6 py-3 border-b-2 border-gray-300 text-left text-sm font-semibold text-gray-700">
                                    Nama Lengkap
                                </th>
                                <th
                                    class="px-6 py-3 border-b-2 border-gray-300 text-left text-sm font-semibold text-gray-700">
                                    Jenis Kelamin
                                </th>
                                <th
                                    class="px-6 py-3 border-b-2 border-gray-300 text-left text-sm font-semibold text-gray-700">
                                    Kelas
                                </th>
                                <th
                                    class="px-6 py-3 border-b-2 border-gray-300 text-left text-sm font-semibold text-gray-700">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswa as $student)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 border-b border-gray-200 text-sm">{{ $student->nis }}</td>
                                    <td class="px-6 py-4 border-b border-gray-200 text-sm">{{ $student->nama_lengkap }}
                                    </td>
                                    <td class="px-6 py-4 border-b border-gray-200 text-sm">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $student->jenis_kelamin == 'L' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                                            {{ $student->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 border-b border-gray-200 text-sm">
                                        {{ $student->kelas->nama_kelas ?? 'Tidak Diketahui' }}
                                    </td>
                                    <td class="px-6 py-4 border-b border-gray-200 text-sm">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('students.detail', $student) }}"
                                                class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-lg transition duration-200"
                                                title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('students.edit', $student) }}"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg transition duration-200"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('students.destroy', $student) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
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
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fas fa-users text-4xl text-gray-300 mb-2"></i>
                                            <p class="text-lg">Tidak ada data siswa</p>
                                            <p class="text-sm mt-1">Klik "Tambah Siswa" untuk menambahkan data baru</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($siswa->count() > 0)
                    <div class="mt-4 text-sm text-gray-600">
                        <i class="fas fa-info-circle mr-1"></i>
                        Total: {{ $siswa->count() }} siswa
                    </div>
                @endif
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <a href="{{ route('kelas.index') }}"
                    class="text-blue-600 hover:text-blue-800 flex items-center space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Daftar Kelas</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.bg-green-100, .bg-red-100, .bg-yellow-100');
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
