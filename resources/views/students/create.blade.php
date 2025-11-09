<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - {{ $kelasModel->nama_kelas ?? 'Kelas' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <nav class="mb-6">
                <ol class="flex items-center space-x-2 text-sm text-gray-600">
                    <li><a href="{{ route('kelas.index') }}" class="hover:text-blue-600 transition-colors">Kelas</a>
                    </li>
                    <li><i class="fas fa-chevron-right text-xs"></i></li>
                    <li><a href="{{ route('students.index', ['kelas' => $kelasModel->nama_kelas]) }}"
                            class="hover:text-blue-600 transition-colors">{{ $kelasModel->nama_kelas }}</a></li>
                    <li><i class="fas fa-chevron-right text-xs"></i></li>
                    <li class="text-blue-600 font-medium">Tambah Siswa</li>
                </ol>
            </nav>

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-white/20 p-2 rounded-lg">
                                <i class="fas fa-user-plus text-white text-xl"></i>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-white">Tambah Data Siswa</h1>
                                <p class="text-blue-100 mt-1">Kelas: {{ $kelasModel->nama_kelas }}</p>
                            </div>
                        </div>
                        <a href="{{ route('students.index', ['kelas' => $kelasModel->nama_kelas]) }}"
                            class="text-white/80 hover:text-white transition-colors">
                            <i class="fas fa-times text-xl"></i>
                        </a>
                    </div>
                </div>

                <div class="p-8">
                    <form action="{{ route('students.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="kelas_id" value="{{ $kelasModel->id }}">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-6">
                                <div>
                                    <label for="nis"
                                        class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                        <i class="fas fa-id-card text-blue-500 mr-2"></i>
                                        NIS (Nomor Induk Siswa)
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="nis" name="nis" value="{{ old('nis') }}"
                                            class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('nis') border-red-500 ring-1 ring-red-500 @enderror"
                                            placeholder="Masukkan NIS siswa" required>
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-hashtag text-gray-400"></i>
                                        </div>
                                    </div>
                                    @error('nis')
                                        <div class="mt-2 flex items-center text-red-600 text-sm">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div>
                                    <label for="nama_lengkap"
                                        class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                        <i class="fas fa-user text-blue-500 mr-2"></i>
                                        Nama Lengkap
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="nama_lengkap" name="nama_lengkap"
                                            value="{{ old('nama_lengkap') }}"
                                            class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('nama_lengkap') border-red-500 ring-1 ring-red-500 @enderror"
                                            placeholder="Masukkan nama lengkap siswa" required>
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-signature text-gray-400"></i>
                                        </div>
                                    </div>
                                    @error('nama_lengkap')
                                        <div class="mt-2 flex items-center text-red-600 text-sm">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div>
                                    <label for="tanggal_lahir"
                                        class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                        <i class="fas fa-calendar-alt text-blue-500 mr-2"></i>
                                        Tanggal Lahir
                                    </label>
                                    <div class="relative">
                                        <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                            value="{{ old('tanggal_lahir') }}"
                                            class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('tanggal_lahir') border-red-500 ring-1 ring-red-500 @enderror"
                                            required>
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-birthday-cake text-gray-400"></i>
                                        </div>
                                    </div>
                                    @error('tanggal_lahir')
                                        <div class="mt-2 flex items-center text-red-600 text-sm">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email"
                                        class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                        <i class="fas fa-envelope text-blue-500 mr-2"></i>
                                        Email
                                    </label>
                                    <div class="relative">
                                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                                            class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('email') border-red-500 ring-1 ring-red-500 @enderror"
                                            placeholder="Masukkan email siswa">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-at text-gray-400"></i>
                                        </div>
                                    </div>
                                    @error('email')
                                        <div class="mt-2 flex items-center text-red-600 text-sm">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="space-y-6">
                                <div>
                                    <label for="jenis_kelamin"
                                        class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                        <i class="fas fa-venus-mars text-blue-500 mr-2"></i>
                                        Jenis Kelamin
                                    </label>
                                    <div class="relative">
                                        <select id="jenis_kelamin" name="jenis_kelamin"
                                            class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 appearance-none @error('jenis_kelamin') border-red-500 ring-1 ring-red-500 @enderror"
                                            required>
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="L"
                                                {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                                                Laki-laki</option>
                                            <option value="P"
                                                {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                                                Perempuan</option>
                                        </select>
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-user-tag text-gray-400"></i>
                                        </div>
                                        <div
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <i class="fas fa-chevron-down text-gray-400"></i>
                                        </div>
                                    </div>
                                    @error('jenis_kelamin')
                                        <div class="mt-2 flex items-center text-red-600 text-sm">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div>
                                    <label for="agama"
                                        class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                        <i class="fas fa-pray text-blue-500 mr-2"></i>
                                        Agama
                                    </label>
                                    <div class="relative">
                                        <select id="agama" name="agama"
                                            class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 appearance-none @error('agama') border-red-500 ring-1 ring-red-500 @enderror"
                                            required>
                                            <option value="">Pilih Agama</option>
                                            <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>
                                                Islam</option>
                                            <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>
                                                Kristen</option>
                                            <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>
                                                Katolik</option>
                                            <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>
                                                Hindu</option>
                                            <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>
                                                Buddha</option>
                                            <option value="Konghucu"
                                                {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                        </select>
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-star-of-david text-gray-400"></i>
                                        </div>
                                        <div
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <i class="fas fa-chevron-down text-gray-400"></i>
                                        </div>
                                    </div>
                                    @error('agama')
                                        <div class="mt-2 flex items-center text-red-600 text-sm">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div>
                                    <label for="no_hp"
                                        class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                        <i class="fas fa-phone text-blue-500 mr-2"></i>
                                        Nomor HP
                                    </label>
                                    <div class="relative">
                                        <input type="tel" id="no_hp" name="no_hp"
                                            value="{{ old('no_hp') }}"
                                            class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('no_hp') border-red-500 ring-1 ring-red-500 @enderror"
                                            placeholder="Masukkan nomor HP siswa">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-mobile-alt text-gray-400"></i>
                                        </div>
                                    </div>
                                    @error('no_hp')
                                        <div class="mt-2 flex items-center text-red-600 text-sm">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div>
                                    <label for="kelas_display"
                                        class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                        <i class="fas fa-chalkboard-teacher text-blue-500 mr-2"></i>
                                        Kelas
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="kelas_display"
                                            value="{{ $kelasModel->nama_kelas }}" readonly
                                            class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-xl shadow-sm bg-blue-50 text-gray-700 font-medium">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-school text-blue-500"></i>
                                        </div>
                                    </div>
                                    <p class="mt-2 text-xs text-gray-500 flex items-center">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Kelas tidak dapat diubah dari halaman ini
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <label for="alamat"
                                class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                                Alamat
                            </label>
                            <div class="relative">
                                <textarea id="alamat" name="alamat" rows="4"
                                    class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 resize-none @error('alamat') border-red-500 ring-1 ring-red-500 @enderror"
                                    placeholder="Masukkan alamat lengkap siswa" required>{{ old('alamat') }}</textarea>
                                <div class="absolute top-3 left-3 flex items-start pointer-events-none">
                                    <i class="fas fa-home text-gray-400 mt-1"></i>
                                </div>
                            </div>
                            @error('alamat')
                                <div class="mt-2 flex items-center text-red-600 text-sm">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div
                            class="mt-10 pt-6 border-t border-gray-200 flex flex-col sm:flex-row justify-end space-y-4 sm:space-y-0 sm:space-x-4">
                            <a href="{{ route('students.index', ['kelas' => $kelasModel->nama_kelas]) }}"
                                class="order-2 sm:order-1 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-3 rounded-xl font-medium transition-all duration-200 flex items-center justify-center shadow-sm">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali
                            </a>
                            <button type="submit"
                                class="order-1 sm:order-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                <i class="fas fa-save mr-2"></i>
                                Simpan Data Siswa
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-6 text-center text-sm text-gray-500">
                <p>Pastikan data yang dimasukkan sudah benar sebelum disimpan</p>
            </div>
        </div>
    </div>


</body>

</html>
