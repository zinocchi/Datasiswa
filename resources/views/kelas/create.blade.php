<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas Baru</title>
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
    <div class="container mx-auto px-4 py-6 max-w-3xl">

        <!-- Clean Minimalist Header -->
        <div class="mb-8 animate-slide-up">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('kelas.index') }}"
                    class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="h-8 w-px bg-gray-300"></div>
                <span class="text-sm text-gray-500 font-medium">Kembali ke Daftar Kelas</span>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 tracking-tight">Tambah Kelas Baru</h1>
            <p class="text-gray-500 mt-2 font-medium">Lengkapi form di bawah untuk menambahkan kelas baru</p>
        </div>

        <!-- Alert Messages -->
        @if ($errors->any())
            <div class="mb-6 animate-fade-in">
                <div class="glass-effect border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-xl shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="bg-red-100 rounded-full p-2 flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold mb-2">Terdapat kesalahan:</p>
                            <ul class="list-disc list-inside space-y-1 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 animate-fade-in">
                <div class="glass-effect border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-xl shadow-sm flex items-center gap-3">
                    <div class="bg-red-100 rounded-full p-2">
                        <i class="fas fa-times text-red-600"></i>
                    </div>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Form Card -->
        <div class="glass-effect rounded-2xl shadow-sm border border-gray-100 overflow-hidden animate-fade-in form-card">
            <div class="p-8">
                <form action="{{ route('kelas.store') }}" method="POST" id="createForm">
                    @csrf

                    <!-- Nama Kelas -->
                    <div class="mb-6">
                        <label for="nama_kelas" class="block text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-chalkboard-teacher text-indigo-500 mr-2"></i>
                            Nama Kelas <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                            id="nama_kelas"
                            name="nama_kelas"
                            value="{{ old('nama_kelas') }}"
                            class="input-focus w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 placeholder-gray-400 font-medium"
                            placeholder="Contoh: XI RPL 1"
                            required>
                        <p class="mt-2 text-sm text-gray-500 flex items-center gap-2">
                            <i class="fas fa-info-circle text-gray-400"></i>
                            Masukkan nama kelas yang unik
                        </p>
                    </div>

                    <!-- Ruang Kelas -->
                    <div class="mb-6">
                        <label for="ruang_kelas" class="block text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-door-open text-blue-500 mr-2"></i>
                            Ruang Kelas <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                            id="ruang_kelas"
                            name="ruang_kelas"
                            value="{{ old('ruang_kelas') }}"
                            class="input-focus w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 placeholder-gray-400 font-medium"
                            placeholder="Contoh: Ruangan 31"
                            required>
                        <p class="mt-2 text-sm text-gray-500 flex items-center gap-2">
                            <i class="fas fa-info-circle text-gray-400"></i>
                            Masukkan nomor atau nama ruangan kelas
                        </p>
                    </div>

                    <!-- Wali Kelas -->
                    <div class="mb-8">
                        <label for="wali_kelas" class="block text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-user-tie text-emerald-500 mr-2"></i>
                            Wali Kelas <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                            id="wali_kelas"
                            name="wali_kelas"
                            value="{{ old('wali_kelas') }}"
                            class="input-focus w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition-all duration-200 text-gray-900 placeholder-gray-400 font-medium"
                            placeholder="Contoh: Pak Budi"
                            required>
                        <p class="mt-2 text-sm text-gray-500 flex items-center gap-2">
                            <i class="fas fa-info-circle text-gray-400"></i>
                            Masukkan nama wali kelas
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                        <a href="{{ route('kelas.index') }}"
                            class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-200 font-medium flex items-center gap-2">
                            <i class="fas fa-times"></i>
                            <span>Batal</span>
                        </a>
                        <button type="submit"
                            class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-all duration-200 shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 font-medium flex items-center gap-2">
                            <i class="fas fa-save"></i>
                            <span>Simpan Kelas</span>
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
                        <li>• Pastikan nama kelas belum digunakan sebelumnya</li>
                        <li>• Gunakan format yang konsisten untuk penamaan kelas</li>
                        <li>• Semua field wajib diisi dengan benar</li>
                    </ul>
                </div>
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

            // Form validation feedback
            const form = document.getElementById('createForm');
            const inputs = form.querySelectorAll('input[required]');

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
