<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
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
            $query = Kelas::orderBy('nama_kelas');

            if ($request->has('search')) {
                $search = $request->input('search');
                $query->where('nama_kelas', 'like', '%' . $search . '%')
                    ->orWhere('wali_kelas', 'like', '%' . $search . '%')
                    ->orWhere('ruang_kelas', 'like', '%' . $search . '%');
            }

            $semuaKelas = $query->get();

            return view('kelas.index', compact('semuaKelas'));
        } catch (Exception $e) {
            logger()->error('Error fetching kelas data: ' . $e->getMessage());
            return view('kelas.index', [
                'semuaKelas' => collect(),
                'error' => 'Gagal memuat data kelas'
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
        return view('kelas.index', compact('kelas'));
    }

    /**
     * Menampilkan form edit kelas
     * Method: GET
     * Route: /kelas/{kelas}/edit
     */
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



    public function destroy(Kelas $kelas): RedirectResponse
    {
        $kelas->loadCount('students');

       if ($kelas->students_count > 0) {
            return redirect()->route('kelas.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa.');
        }

        $kelas->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
    
}
