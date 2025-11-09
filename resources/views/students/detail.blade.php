<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa - {{ $student->nama_lengkap ?? 'Siswa' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="mb-6">
                <ol class="flex items-center space-x-2 text-sm text-gray-600">
                    <li><a href="{{ route('kelas.index') }}" class="hover:text-blue-600 transition-colors">Kelas</a></li>
                    <li><i class="fas fa-chevron-right text-xs"></i></li>
                    <li><a href="{{ route('students.index', ['kelas' => $kelasModel->nama_kelas]) }}"
                            class="hover:text-blue-600 transition-colors">{{ $kelasModel->nama_kelas }}</a></li>
                    <li><i class="fas fa-chevron-right text-xs"></i></li>
                    <li class="text-blue-600 font-medium">Detail Siswa</li>
                </ol>
            </nav>

            <!-- Card Utama -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-white/20 p-2 rounded-lg">
                                <i class="fas fa-user-circle text-white text-xl"></i>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-white">Detail Data Siswa</h1>
                                <p class="text-blue-100 mt-1">{{ $student->nama_lengkap }}</p>
                            </div>
                        </div>
                        <a href="{{ route('students.index', ['kelas' => $kelasModel->nama_kelas]) }}"
                            class="text-white/80 hover:text-white transition-colors">
                            <i class="fas fa-times text-xl"></i>
                        </a>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Kolom 1 - Data Pribadi -->
                        <div class="space-y-6">
                            <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
                                <h2 class="text-lg font-semibold text-blue-800 mb-4 flex items-center">
                                    <i class="fas fa-id-card mr-2"></i>
                                    Data Pribadi
                                </h2>

                                <!-- NIS -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">NIS</label>
                                    <div class="flex items-center p-3 bg-white rounded-lg border border-gray-200">
                                        <i class="fas fa-hashtag text-gray-400 mr-3"></i>
                                        <span class="text-gray-800 font-medium">{{ $student->nis }}</span>
                                    </div>
                                </div>

                                <!-- Nama Lengkap -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Nama Lengkap</label>
                                    <div class="flex items-center p-3 bg-white rounded-lg border border-gray-200">
                                        <i class="fas fa-user text-gray-400 mr-3"></i>
                                        <span class="text-gray-800 font-medium">{{ $student->nama_lengkap }}</span>
                                    </div>
                                </div>

                                <!-- Jenis Kelamin -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Jenis Kelamin</label>
                                    <div class="flex items-center p-3 bg-white rounded-lg border border-gray-200">
                                        <i class="fas fa-venus-mars text-gray-400 mr-3"></i>
                                        <span class="text-gray-800 font-medium">
                                            @if($student->jenis_kelamin == 'L')
                                                Laki-laki
                                            @else
                                                Perempuan
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <!-- Tanggal Lahir -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Tanggal Lahir</label>
                                    <div class="flex items-center p-3 bg-white rounded-lg border border-gray-200">
                                        <i class="fas fa-calendar-alt text-gray-400 mr-3"></i>
                                        <span class="text-gray-800 font-medium">
                                            {{ \Carbon\Carbon::parse($student->tanggal_lahir)->format('d F Y') }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Agama -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Agama</label>
                                    <div class="flex items-center p-3 bg-white rounded-lg border border-gray-200">
                                        <i class="fas fa-pray text-gray-400 mr-3"></i>
                                        <span class="text-gray-800 font-medium">{{ $student->agama }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom 2 - Data Kontak & Kelas -->
                        <div class="space-y-6">
                            <div class="bg-green-50 rounded-xl p-4 border border-green-100">
                                <h2 class="text-lg font-semibold text-green-800 mb-4 flex items-center">
                                    <i class="fas fa-address-book mr-2"></i>
                                    Data Kontak
                                </h2>

                                <!-- Email -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                                    <div class="flex items-center p-3 bg-white rounded-lg border border-gray-200">
                                        <i class="fas fa-envelope text-gray-400 mr-3"></i>
                                        <span class="text-gray-800 font-medium">
                                            {{ $student->email ?? '-' }}
                                        </span>
                                    </div>
                                </div>

                                <!-- No. HP -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Nomor HP</label>
                                    <div class="flex items-center p-3 bg-white rounded-lg border border-gray-200">
                                        <i class="fas fa-phone text-gray-400 mr-3"></i>
                                        <span class="text-gray-800 font-medium">
                                            {{ $student->no_hp ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-purple-50 rounded-xl p-4 border border-purple-100">
                                <h2 class="text-lg font-semibold text-purple-800 mb-4 flex items-center">
                                    <i class="fas fa-school mr-2"></i>
                                    Data Kelas
                                </h2>

                                <!-- Kelas -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Kelas</label>
                                    <div class="flex items-center p-3 bg-white rounded-lg border border-gray-200">
                                        <i class="fas fa-chalkboard-teacher text-gray-400 mr-3"></i>
                                        <span class="text-gray-800 font-medium">{{ $kelasModel->nama_kelas }}</span>
                                    </div>
                                </div>

                                <!-- Wali Kelas -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Wali Kelas</label>
                                    <div class="flex items-center p-3 bg-white rounded-lg border border-gray-200">
                                        <i class="fas fa-user-tie text-gray-400 mr-3"></i>
                                        <span class="text-gray-800 font-medium">
                                            {{ $kelasModel->wali_kelas ?? 'Belum ditentukan' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alamat (Full Width) -->
                    <div class="mt-6">
                        <div class="bg-orange-50 rounded-xl p-4 border border-orange-100">
                            <h2 class="text-lg font-semibold text-orange-800 mb-4 flex items-center">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                Alamat
                            </h2>
                            <div class="p-3 bg-white rounded-lg border border-gray-200">
                                <div class="flex items-start">
                                    <i class="fas fa-home text-gray-400 mr-3 mt-1"></i>
                                    <p class="text-gray-800 leading-relaxed">{{ $student->alamat }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="mt-10 pt-6 border-t border-gray-200 flex flex-col sm:flex-row justify-between space-y-4 sm:space-y-0">
                        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                            <a href="{{ route('students.index', ['kelas' => $kelasModel->nama_kelas]) }}"
                                class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-3 rounded-xl font-medium transition-all duration-200 flex items-center justify-center shadow-sm">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali ke Daftar
                            </a>
                            <a href="{{ route('students.edit', ['student' => $student->id, 'kelas' => $kelasModel->nama_kelas]) }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 flex items-center justify-center shadow-sm">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Data
                            </a>
                        </div>

                        <form action="{{ route('students.destroy', ['student' => $student->id, 'kelas' => $kelasModel->nama_kelas]) }}"
                              method="POST"
                              class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 flex items-center justify-center shadow-sm w-full sm:w-auto"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
                                <i class="fas fa-trash mr-2"></i>
                                Hapus Data
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="mt-6 text-center text-sm text-gray-500">
                <p>Data terakhir diperbarui: {{ $student->updated_at->format('d F Y H:i') }}</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Konfirmasi sebelum menghapus
            const deleteForms = document.querySelectorAll('.delete-form');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Apakah Anda yakin ingin menghapus data siswa ini?')) {
                        e.preventDefault();
                    }
                });
            });

            const cards = document.querySelectorAll('.bg-blue-50, .bg-green-50, .bg-purple-50, .bg-orange-50');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.classList.add('shadow-md', 'transform', 'scale-[1.01]');
                });

                card.addEventListener('mouseleave', function() {
                    this.classList.remove('shadow-md', 'transform', 'scale-[1.01]');
                });
            });
        });
    </script>
</body>

</html>
