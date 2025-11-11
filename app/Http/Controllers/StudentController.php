<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Exception;

class StudentController extends Controller
{

    public function index(Request $request): View
    {
        $query = Student::orderBy('nama_lengkap');

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nis', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
        }
        $kelasNama = $request->route('kelas');
        $kelasModel = Kelas::where('nama_kelas', $kelasNama)->first();

        return view('students.index', [
            'students' => $query->where('kelas_id', $kelasModel->id)->get(),
            'kelasModel' => $kelasModel,
            'search' => $request->input('search', ''),
        ]);
    }

    /**
     */
    public function create($kelas): View
    {
        $kelasModel = Kelas::where('nama_kelas', $kelas)->first();

        if (!$kelasModel) {
            abort(404, 'Kelas tidak ditemukan.');
        }

        return view('students.create', compact('kelasModel'));
    }

    /**
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nis' => 'required|string|max:20|unique:students,nis',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_lahir' => 'nullable|date',
            'email' => 'nullable|email|max:255',
            'agama' => 'nullable|string|max:50',
            'no_hp' => 'nullable|string|max:20',
        ]);

        try {
            DB::transaction(function () use ($validatedData) {
                Student::create($validatedData);
            });

            $kelas = Kelas::find($validatedData['kelas_id']);
            return redirect()->route('students.index', ['kelas' => $kelas->nama_kelas])
                ->with('success', 'Data siswa berhasil ditambahkan.');
        } catch (Exception $e) {
            logger()->error('Error creating student: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal menambahkan data siswa.');
        }
    }


    public function edit(Student $student): View
    {
        $kelasModel = $student->kelas;

        if (!$kelasModel) {
            abort(404, 'Kelas tidak ditemukan.');
        }

        return view('students.edit', compact('kelasModel', 'student'));
    }


    public function update(Request $request, Student $student): RedirectResponse
    {
        $validatedData = $request->validate([
            'nis' => 'required|string|max:20|unique:students,nis,' . $student->id,
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_lahir' => 'nullable|date',
            'email' => 'nullable|email|max:255',
            'agama' => 'nullable|string|max:50',
            'no_hp' => 'nullable|string|max:20',
        ]);

        try {
            DB::transaction(function () use ($student, $validatedData) {
                $student->update($validatedData);
            });

            $kelas = Kelas::find($validatedData['kelas_id']);
            return redirect()->route('students.index', ['kelas' => $kelas->nama_kelas])
                ->with('success', 'Data siswa berhasil diubah.');
        } catch (Exception $e) {
            logger()->error('Error updating student: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal mengubah data siswa.');
        }
    }

    public function destroy(Student $student): RedirectResponse
    {
        try {
            $kelasNama = $student->kelas->nama_kelas;
            $student->delete();

            return redirect()->route('students.index', ['kelas' => $kelasNama])
                ->with('success', 'Data siswa berhasil dihapus.');
        } catch (Exception $e) {
            logger()->error('Error deleting student: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghapus data siswa.');
        }
    }

    public function show(Student $student): View
    {
        $kelasModel = $student->kelas;
        return view('students.detail', compact('student', 'kelasModel'));
    }
}
