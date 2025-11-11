<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - {{ $kelasModel->nama_kelas ?? 'Kelas' }}</title>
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

        .input-focus:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.15);
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .form-card {
            transition: all 0.3s ease;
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
                <span class="text-sm text-gray-500 font-medium">Tambah Siswa</span>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 tracking-tight">Tambah Data Siswa</h1>
            <p class="text-gray-500 mt-2 font-medium">Lengkapi form di bawah untuk menambahkan siswa baru ke kelas {{ $kelasModel->nama_kelas }}</p>
        </div>

        <!-- Form Card -->
        <div class="glass-effect rounded-2xl shadow-sm border border-gray-100 overflow-hidden animate-fade-in form-card">
            <div class="p-8">
                <form action="{{ route('students.store') }}" method="POST" id="createStudentForm">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $kelasModel->id }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-6">
                            <!-- NIS -->
                            <div>
                                <label for="nis" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-id-card text-indigo-500 mr-2"></i>
                                    NIS (Nomor Induk Siswa) <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                    id="nis"
                                    name="nis"
                                    value="{{ old('nis') }}"
                                    class="input-focus w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 placeholder-gray-400 font-medium @error('nis') border-red-500 @enderror"
                                    placeholder="Contoh: 12345678"
                                    required>
                                @error('nis')
                                    <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Nama Lengkap -->
                            <div>
                                <label for="nama_lengkap" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-user text-blue-500 mr-2"></i>
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                    id="nama_lengkap"
                                    name="nama_lengkap"
                                    value="{{ old('nama_lengkap') }}"
                                    class="input-focus w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 placeholder-gray-400 font-medium @error('nama_lengkap') border-red-500 @enderror"
                                    placeholder="Contoh: Ahmad Fauzi"
                                    required>
                                @error('nama_lengkap')
                                    <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Tanggal Lahir -->
                            <div>
                                <label for="tanggal_lahir" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-calendar-alt text-emerald-500 mr-2"></i>
                                    Tanggal Lahir <span class="text-red-500">*</span>
                                </label>
                                <input type="date"
                                    id="tanggal_lahir"
                                    name="tanggal_lahir"
                                    value="{{ old('tanggal_lahir') }}"
                                    class="input-focus w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 font-medium @error('tanggal_lahir') border-red-500 @enderror"
                                    required>
                                @error('tanggal_lahir')
                                    <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-envelope text-amber-500 mr-2"></i>
                                    Email
                                </label>
                                <input type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="input-focus w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 placeholder-gray-400 font-medium @error('email') border-red-500 @enderror"
                                    placeholder="Contoh: siswa@email.com">
                                @error('email')
                                    <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-6">
                            <!-- Jenis Kelamin -->
                            <div>
                                <label for="jenis_kelamin" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-venus-mars text-purple-500 mr-2"></i>
                                    Jenis Kelamin <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="jenis_kelamin"
                                    name="jenis_kelamin"
                                    class="input-focus w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 font-medium appearance-none @error('jenis_kelamin') border-red-500 @enderror"
                                    required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Agama -->
                            <div>
                                <label for="agama" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-pray text-teal-500 mr-2"></i>
                                    Agama <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="agama"
                                    name="agama"
                                    class="input-focus w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 font-medium appearance-none @error('agama') border-red-500 @enderror"
                                    required>
                                    <option value="">Pilih Agama</option>
                                    <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                    <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                    <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                    <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                    <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                    <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                </select>
                                @error('agama')
                                    <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- No HP -->
                            <div>
                                <label for="no_hp" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-phone text-green-500 mr-2"></i>
                                    Nomor HP
                                </label>
                                <input type="tel"
                                    id="no_hp"
                                    name="no_hp"
                                    value="{{ old('no_hp') }}"
                                    class="input-focus w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 placeholder-gray-400 font-medium @error('no_hp') border-red-500 @enderror"
                                    placeholder="Contoh: 081234567890">
                                @error('no_hp')
                                    <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Kelas (Read Only) -->
                            <div>
                                <label for="kelas_display" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-chalkboard-teacher text-indigo-500 mr-2"></i>
                                    Kelas
                                </label>
                                <input type="text"
                                    id="kelas_display"
                                    value="{{ $kelasModel->nama_kelas }}"
                                    readonly
                                    class="w-full px-5 py-4 bg-indigo-50 border-2 border-indigo-200 rounded-xl text-gray-900 font-semibold">
                                <p class="mt-2 text-xs text-gray-500 flex items-center gap-2">
                                    <i class="fas fa-info-circle"></i>
                                    Kelas tidak dapat diubah dari halaman ini
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Alamat (Full Width) -->
                    <div class="mt-6">
                        <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                            Alamat <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="alamat"
                            name="alamat"
                            rows="4"
                            class="input-focus w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 placeholder-gray-400 font-medium resize-none @error('alamat') border-red-500 @enderror"
                            placeholder="Masukkan alamat lengkap siswa"
                            required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('students.index', ['kelas' => $kelasModel->nama_kelas]) }}"
                            class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-200 font-medium flex items-center gap-2">
                            <i class="fas fa-times"></i>
                            <span>Batal</span>
                        </a>
                        <button type="submit"
                            class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-all duration-200 shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 font-medium flex items-center gap-2">
                            <i class="fas fa-save"></i>
                            <span>Simpan Data Siswa</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Card -->
        <div class="mt-6 glass-effect rounded-2xl p-5 border border-gray-100 animate-fade-in">
            <div class="flex items-start gap-3">
                <div class="bg-amber-100 rounded-lg p-2 flex-shrink-0">
                    <i class="fas fa-lightbulb text-amber-600"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900 mb-1">Tips:</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Pastikan NIS yang dimasukkan belum terdaftar</li>
                        <li>• Isi semua field yang bertanda bintang (*) wajib</li>
                        <li>• Periksa kembali data sebelum menyimpan</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation feedback
            const form = document.getElementById('createStudentForm');
            const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');

            inputs.forEach(input => {
                input.addEventListener('invalid', function(e) {
                    e.preventDefault();
                    this.classList.add('border-red-500');
                    this.classList.remove('border-gray-200');
                });

                input.addEventListener('input', function() {
                    if (this.validity.valid) {
                        this.classList.remove('border-red-500');
                        this.classList.add('border-gray-200');
                    }
                });
            });

            // Submit button loading state
            form.addEventListener('submit', function() {
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i><span>Menyimpan...</span>';
            });
        });
    </script>
</body>

</html>
