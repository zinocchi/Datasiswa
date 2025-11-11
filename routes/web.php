<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\StudentController;

Route::get('/', [KelasController::class, 'index'])->name('kelas.index');
Route::get('/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
Route::get('/kelas/{kelas}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
Route::put('/kelas/{kelas}', [KelasController::class, 'update'])->name('kelas.update');

Route::get('/students/{kelas}', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/create/{kelas}', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
Route::get('/students/detail/{student}', [StudentController::class, 'show'])->name('students.detail');

Route::post('/kelas/{kelas}/delete', [KelasController::class, 'destroy'])->name('kelas.destroy');
Route::get('/kelas/trash', [KelasController::class, 'trash'])->name('kelas.trash');
Route::post('/kelas/{id}/restore', [KelasController::class, 'restore'])->name('kelas.restore');
Route::delete('/kelas/{id}/force-delete', [KelasController::class, 'forceDelete'])->name('kelas.force-delete');

