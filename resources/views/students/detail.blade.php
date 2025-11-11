<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa - {{ $student->nama_lengkap ?? 'Siswa' }}</title>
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

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .info-card {
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }

        .btn-action {
            transition: all 0.2s ease;
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-5xl">

        <!-- Clean Minimalist Header -->
        <div class="mb-8 animate-slide-up">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('kelas.index') }}"
                    class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="h-8 w-px bg-gray-300"></div>
                <a href="{{ route('students.index', ['kelas' => $kelasModel->nama_kelas]) }}"
                    class="text-sm text-gray-500 font-medium hover:text-gray-700 transition-colors">
                    {{ $kelasModel->nama_kelas }}
                </a>
                <div class="h-8 w-px bg-gray-300"></div>
                <span class="text-sm text-gray-500 font-medium">Detail Siswa</span>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0 h-16 w-16 bg-gradient-to-br from-indigo-400 to-indigo-600 rounded-2xl flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                    {{ strtoupper(substr($student->nama_lengkap, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 tracking-tight">{{ $student->nama_lengkap }}</h1>
                    <p class="text-gray-500 mt-1 font-medium">NIS: {{ $student->nis }}</p>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Data Pribadi Card -->
            <div class="glass-effect rounded-2xl shadow-sm border border-gray-100 overflow-hidden animate-fade-in info-card">
                <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
                    <h2 class="text-lg font-bold text-white flex items-center">
                        <i class="fas fa-id-card mr-2"></i>
                        Data Pribadi
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <!-- NIS -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">NIS</label>
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                            <div class="bg-indigo-100 rounded-lg p-2">
                                <i class="fas fa-hashtag text-indigo-600"></i>
                            </div>
                            <span class="text-gray-900 font-semibold">{{ $student->nis }}</span>
                        </div>
                    </div>

                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                            <div class="bg-blue-100 rounded-lg p-2">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <span class="text-gray-900 font-semibold">{{ $student->nama_lengkap }}</span>
                        </div>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Jenis Kelamin</label>
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                            @if($student->jenis_kelamin == 'L')
                                <div class="bg-blue-100 rounded-lg p-2">
                                    <i class="fas fa-mars text-blue-600"></i>
                                </div>
                                <span class="text-gray-900 font-semibold">Laki-laki</span>
                            @else
                                <div class="bg-pink-100 rounded-lg p-2">
                                    <i class="fas fa-venus text-pink-600"></i>
                                </div>
                                <span class="text-gray-900 font-semibold">Perempuan</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Tanggal Lahir</label>
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                            <div class="bg-emerald-100 rounded-lg p-2">
                                <i class="fas fa-calendar-alt text-emerald-600"></i>
                            </div>
                            <span class="text-gray-900 font-semibold">
                                {{ \Carbon\Carbon::parse($student->tanggal_lahir)->format('d F Y') }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Agama</label>
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                            <div class="bg-teal-100 rounded-lg p-2">
                                <i class="fas fa-pray text-teal-600"></i>
                            </div>
                            <span class="text-gray-900 font-semibold">{{ $student->agama }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="glass-effect rounded-2xl shadow-sm border border-gray-100 overflow-hidden animate-fade-in info-card">
                    <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 px-6 py-4">
                        <h2 class="text-lg font-bold text-white flex items-center">
                            <i class="fas fa-address-book mr-2"></i>
                            Data Kontak
                        </h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Email</label>
                            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                                <div class="bg-amber-100 rounded-lg p-2">
                                    <i class="fas fa-envelope text-amber-600"></i>
                                </div>
                                <span class="text-gray-900 font-semibold">{{ $student->email ?? '-' }}</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nomor HP</label>
                            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                                <div class="bg-green-100 rounded-lg p-2">
                                    <i class="fas fa-phone text-green-600"></i>
                                </div>
                                <span class="text-gray-900 font-semibold">{{ $student->no_hp ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl shadow-sm border border-gray-100 overflow-hidden animate-fade-in info-card">
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                        <h2 class="text-lg font-bold text-white flex items-center">
                            <i class="fas fa-school mr-2"></i>
                            Data Kelas
                        </h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Kelas</label>
                            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                                <div class="bg-indigo-100 rounded-lg p-2">
                                    <i class="fas fa-chalkboard-teacher text-indigo-600"></i>
                                </div>
                                <span class="text-gray-900 font-semibold">{{ $kelasModel->nama_kelas }}</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Wali Kelas</label>
                            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                                <div class="bg-purple-100 rounded-lg p-2">
                                    <i class="fas fa-user-tie text-purple-600"></i>
                                </div>
                                <span class="text-gray-900 font-semibold">{{ $kelasModel->wali_kelas ?? 'Belum ditentukan' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-effect rounded-2xl shadow-sm border border-gray-100 overflow-hidden animate-fade-in info-card mb-6">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                <h2 class="text-lg font-bold text-white flex items-center">
                    <i class="fas fa-map-marker-alt mr-2"></i>
                    Alamat
                </h2>
            </div>
            <div class="p-6">
                <div class="flex items-start gap-3 p-4 bg-gray-50 rounded-xl">
                    <div class="bg-red-100 rounded-lg p-2 flex-shrink-0">
                        <i class="fas fa-home text-red-600"></i>
                    </div>
                    <p class="text-gray-900 leading-relaxed font-medium">{{ $student->alamat }}</p>
                </div>
            </div>
        </div>

        <div class="glass-effect rounded-2xl shadow-sm border border-gray-100 p-6 animate-fade-in">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                    <a href="{{ route('students.index', ['kelas' => $kelasModel->nama_kelas]) }}"
                        class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-200 font-medium flex items-center justify-center gap-2 btn-action">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                    <a href="{{ route('students.edit', ['student' => $student->id, 'kelas' => $kelasModel->nama_kelas]) }}"
                        class="px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white rounded-xl transition-all duration-200 font-medium flex items-center justify-center gap-2 btn-action shadow-lg shadow-blue-500/30">
                        <i class="fas fa-pen"></i>
                        <span>Edit Data</span>
                    </a>
                </div>

                <form action="{{ route('students.destroy', ['student' => $student->id, 'kelas' => $kelasModel->nama_kelas]) }}"
                      method="POST"
                      class="delete-form w-full sm:w-auto">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full px-6 py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl transition-all duration-200 font-medium flex items-center justify-center gap-2 btn-action shadow-lg shadow-red-500/30"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa {{ $student->nama_lengkap }}?')">
                        <i class="fas fa-trash"></i>
                        <span>Hapus Data</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-6 text-center">
            <div class="glass-effect rounded-xl p-4 border border-gray-100 inline-block">
                <p class="text-sm text-gray-600">
                    <i class="fas fa-clock mr-2 text-gray-400"></i>
                    Data terakhir diperbarui: <span class="font-semibold">{{ $student->updated_at->format('d F Y, H:i') }} WIB</span>
                </p>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('.delete-form');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const studentName = '{{ $student->nama_lengkap }}';
                    if (!confirm(`Apakah Anda yakin ingin menghapus data siswa ${studentName}?`)) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>

</html>
