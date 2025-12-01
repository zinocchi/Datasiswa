<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Exception;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $query = Kelas::withCount('siswa')->orderBy('nama_kelas');

            if ($request->has('search')) {
                $search = $request->input('search');
                $query->where('nama_kelas', 'like', '%' . $search . '%')
                    ->orWhere('wali_kelas', 'like', '%' . $search . '%')
                    ->orWhere('ruang_kelas', 'like', '%' . $search . '%');
            }

            $semuaKelas = $query->get();
            $trashedCount = Kelas::onlyTrashed()->count();

            return view('kelas.index', compact('semuaKelas', 'trashedCount'));
        } catch (Exception $e) {
            logger()->error('Error fetching kelas data: ' . $e->getMessage());
            return view('kelas.index', [
                'semuaKelas' => collect(),
                'trashedCount' => 0,
                'error' => 'Gagal memuat data kelas'
            ]);
        }
    }

    public function trash(Request $request): View
    {
        try {
            $query = Kelas::onlyTrashed()->withCount('siswa')->orderBy('deleted_at', 'desc');

            if ($request->has('search')) {
                $search = $request->input('search');
                $query->where('nama_kelas', 'like', '%' . $search . '%')
                    ->orWhere('wali_kelas', 'like', '%' . $search . '%')
                    ->orWhere('ruang_kelas', 'like', '%' . $search . '%');
            }

            $trashedKelas = $query->get();

            return view('kelas.trash', compact('trashedKelas'));
        } catch (Exception $e) {
            logger()->error('Error fetching trashed kelas data: ' . $e->getMessage());
            return view('kelas.trash', [
                'trashedKelas' => collect(),
                'error' => 'Gagal memuat data trash'
            ]);
        }
    }

    public function create(): View
    {
        return view('kelas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nama_kelas' => 'required|string|max:100|unique:kelas,nama_kelas',
            'wali_kelas' => 'required|string|max:255|unique:kelas,wali_kelas',
            'ruang_kelas' => 'required|string|max:50|unique:kelas,ruang_kelas',
        ], [
            'nama_kelas.unique' => 'Nama kelas sudah digunakan.',
            'wali_kelas.unique' => 'Wali kelas sudah menjadi wali kelas dari kelas lain.',
            'ruang_kelas.unique' => 'Ruang kelas sudah digunakan untuk ruangan lain.',
        ]);

        try {
            DB::transaction(function () use ($validatedData) {
                Kelas::create($validatedData);
            });

            return redirect()->route('kelas.index')
                ->with('success', 'Data kelas berhasil ditambahkan.');
        } catch (Exception $e) {
            logger()->error('Error creating kelas: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal menambahkan data kelas.');
        }
    }

    public function show(Kelas $kelas): View
    {
        return view('kelas.show', compact('kelas'));
    }

    public function edit(Kelas $kelas): View
    {
        return view('kelas.edit', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $validatedData = $request->validate([
            'nama_kelas' => 'required|string|max:100|unique:kelas,nama_kelas,' . $kelas->id,
            'wali_kelas' => 'required|string|max:255|unique:kelas,wali_kelas,' . $kelas->id,
            'ruang_kelas' => 'required|string|max:50|unique:kelas,ruang_kelas,' . $kelas->id,
        ], [
            'nama_kelas.unique' => 'Nama kelas sudah digunakan.',
            'wali_kelas.unique' => 'Wali kelas sudah menjadi wali kelas dari kelas lain.',
            'ruang_kelas.unique' => 'Ruang kelas sudah digunakan untuk ruangan lain.',
        ]);

        try {
            DB::transaction(function () use ($kelas, $validatedData) {
                $kelas->update($validatedData);
            });

            return redirect()->route('kelas.index')
                ->with('success', 'Data kelas berhasil diubah.');
        } catch (Exception $e) {
            logger()->error('Error updating kelas: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal mengubah data kelas.');
        }
    }

    public function destroy(Request $request, Kelas $kelas): RedirectResponse
    {
        $deleteType = $request->input('delete_type', 'soft');

        try {
            if ($deleteType === 'hard') {
                // Hard delete - hapus permanen
                DB::transaction(function () use ($kelas) {
                    // Hapus semua siswa yang terkait secara permanen
                    $kelas->siswa()->forceDelete();
                    $kelas->forceDelete();
                });

                $message = 'Data kelas berhasil dihapus permanen beserta semua data siswa.';
            } else {
                // Soft delete
                $kelas->delete();
                $message = 'Data kelas berhasil dipindahkan ke trash.';
            }

            return redirect()->route('kelas.index')
                ->with('success', $message);
        } catch (Exception $e) {
            logger()->error('Error deleting kelas: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghapus data kelas: ' . $e->getMessage());
        }
    }

    public function restore($id): RedirectResponse
    {
        try {
            // CARI DI TRASH - gunakan onlyTrashed()
            $kelas = Kelas::onlyTrashed()->where('id', $id)->firstOrFail();

            // Restore kelas dan semua siswa yang terkait
            DB::transaction(function () use ($kelas) {
                $kelas->restore();
                // Restore semua siswa yang terkait dengan kelas ini
                Student::onlyTrashed()->where('kelas_id', $kelas->id)->restore();
            });

            return redirect()->route('kelas.trash')
                ->with('success', 'Kelas ' . $kelas->nama_kelas . ' berhasil dikembalikan dari trash beserta semua data siswa.');
        } catch (Exception $e) {
            logger()->error('Error restoring kelas: ' . $e->getMessage());
            return redirect()->route('kelas.trash')
                ->with('error', 'Gagal mengembalikan data kelas. Data tidak ditemukan di trash.');
        }
    }

    public function forceDelete($id): RedirectResponse
    {
        try {
            // CARI DI TRASH - gunakan onlyTrashed()
            $kelas = Kelas::onlyTrashed()->where('id', $id)->firstOrFail();

            DB::transaction(function () use ($kelas) {
                // Hapus permanen siswa yang terkait
                $kelas->siswa()->forceDelete();
                // Hapus permanen kelas
                $kelas->forceDelete();
            });

            return redirect()->route('kelas.trash')
                ->with('success', 'Kelas ' . $kelas->nama_kelas . ' berhasil dihapus permanen beserta semua data siswa.');
        } catch (Exception $e) {
            logger()->error('Error force deleting kelas: ' . $e->getMessage());
            return redirect()->route('kelas.trash')
                ->with('error', 'Gagal menghapus permanen data kelas. Data tidak ditemukan di trash.');
        }
    }
}
