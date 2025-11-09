<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gradient-to-br from-blue-50 to-indigo-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="mb-10">
            <div class="bg-gradient-to-r from-primary-500 to-indigo-600 rounded-2xl p-6 shadow-lg">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <h1 class="text-3xl md:text-4xl font-bold text-white">Daftar Kelas</h1>
                        <p class="text-primary-100 mt-2">SMK Negeri 4 Kota Tangerang</p>
                    </div>
                    <a href="{{ route('kelas.create') }}"
                        class="bg-white text-primary-600 hover:bg-primary-50 px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:-translate-y-1 shadow-md flex items-center">
                        <i class="fas fa-plus mr-2"></i>Tambah Kelas
                    </a>
                </div>
            </div>
        </div>

        <div class="mb-8 space-y-4">
            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm animate-fade-in">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 text-green-500">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm animate-fade-in">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 text-red-500">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-red-700">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (isset($error))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm animate-fade-in">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 text-red-500">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-red-700">{{ $error }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            @if ($semuaKelas->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-primary-50 to-indigo-50">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase tracking-wider">
                                    No
                                </th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase tracking-wider">
                                    Nama Kelas
                                </th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase tracking-wider">
                                    Ruang Kelas
                                </th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase tracking-wider">
                                    Wali Kelas
                                </th>

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($semuaKelas as $index => $kelas)
                                <tr class="hover:bg-primary-50 transition duration-300 group">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="bg-primary-100 rounded-lg p-2 mr-3">
                                                <i class="fas fa-chalkboard-teacher text-primary-600"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900">
                                                    {{ $kelas->nama_kelas }}</div>
                                                <div class="text-xs text-gray-500">Kelas</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="bg-indigo-100 rounded-full p-2 mr-3">
                                                <i class="fas fa-school text-indigo-600"></i>
                                            </div>
                                            <div class="text-sm font-medium text-gray-900">{{ $kelas->ruang_kelas }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="bg-indigo-100 rounded-full p-2 mr-3">
                                                <i class="fas fa-user text-indigo-600"></i>
                                            </div>
                                            <div class="text-sm font-medium text-gray-900">{{ $kelas->wali_kelas }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('students.index', $kelas->nama_kelas) }}"
                                                class="bg-green-100 text-green-700 hover:bg-green-200 px-3 py-2 rounded-lg transition duration-200 transform hover:scale-105 flex items-center"
                                                title="Lihat Detail">
                                                <i class="fas fa-eye mr-1"></i>
                                                <span class="hidden md:inline">Detail</span>
                                            </a>
                                            <a href="{{ route('kelas.edit', $kelas) }}"
                                                class="bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-2 rounded-lg transition duration-200 transform hover:scale-105 flex items-center"
                                                title="Edit">
                                                <i class="fas fa-edit mr-1"></i>
                                                <span class="hidden md:inline">Edit</span>
                                            </a>
                                            <form action="{{ route('kelas.destroy', $kelas) }}" method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-100 text-red-700 hover:bg-red-200 px-3 py-2 rounded-lg transition duration-200 transform hover:scale-105 flex items-center"
                                                    title="Hapus">
                                                    <i class="fas fa-trash mr-1"></i>
                                                    <span class="hidden md:inline">Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-16">
                    <div class="max-w-md mx-auto">
                        <div
                            class="bg-gradient-to-br from-primary-50 to-indigo-50 rounded-full w-32 h-32 flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-chalkboard text-primary-500 text-5xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Belum ada data kelas</h3>
                        <p class="text-gray-600 mb-6">Mulai dengan menambahkan kelas pertama Anda</p>
                        <a href="{{ route('kelas.create') }}"
                            class="inline-flex items-center bg-gradient-to-r from-primary-500 to-indigo-600 hover:from-primary-600 hover:to-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:-translate-y-1 shadow-md">
                            <i class="fas fa-plus mr-2"></i>Tambah Kelas Pertama
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.5s ease-out;
        }
    </style>
</body>

</html>
