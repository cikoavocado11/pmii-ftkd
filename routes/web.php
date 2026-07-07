<?php

use App\Http\Controllers\AuthController;
use App\Models\Agenda;
use App\Models\Anggota;
use App\Models\Arsip;
use App\Models\Konten;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('beranda');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

//tampilan halaman publik

Route::get('/struktur pengurus', function () {
    $pengurusRayon = collect([
        ['nama' => 'Muhamad Ezra Haikal Purboyo', 'keyword' => 'ezra', 'jabatan' => 'Ketua Rayon', 'jurusan' => 'Teknik Informatika', 'status' => 'Pengurus'],
        ['nama' => 'Sehan Zaki Nurmilad', 'keyword' => 'sehan', 'jabatan' => 'Sekretaris', 'jurusan' => 'Teknik Informatika', 'status' => 'Pengurus'],
        ['nama' => 'Rhealita Shani', 'keyword' => 'rhealita', 'jabatan' => 'Bendahara', 'jurusan' => 'Teknik Informatika', 'status' => 'Pengurus'],
        ['nama' => 'M. Hafiz Putra', 'keyword' => 'hafiz', 'jabatan' => 'Ketua Bidang Kaderisasi', 'jurusan' => 'Teknik Informatika', 'status' => 'Pengurus'],
    ])->map(function (array $item): object {
        $anggota = Anggota::where(function ($query) use ($item): void {
            $query->where('nama', 'like', "%{$item['nama']}%")
                ->orWhere('nama', 'like', "%{$item['keyword']}%")
                ->orWhere('status', 'Pengurus');
        })->first();

        return (object) [
            'nama' => $anggota?->nama ?? $item['nama'],
            'jabatan' => $item['jabatan'],
            'jurusan' => $anggota?->jurusan ?? $item['jurusan'],
            'status' => $anggota?->status ?? $item['status'],
            'foto_url' => $anggota?->foto_url ?? 'https://i.pravatar.cc/80?u=' . urlencode($item['nama']),
        ];
    })->values();

    $berandaSections = Konten::whereIn('section', ['home_pengurus','home_profil','home_jejak','home_last_update','struktur_pengurus'])
        ->orderBy('section')
        ->get()
        ->keyBy('section');

    return view('public.struktur', compact('berandaSections', 'pengurusRayon'));
})->name('struktur pengurus');

Route::get('/arsip administrasi', function () {
    return view('admin.arsip');
})->name('arsip');

Route::get('/beranda', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    $agendas = Agenda::where('tanggal', '>=', now())
        ->orderBy('tanggal')
        ->get();

    $arsips = Arsip::latest()->get();
    $kontens = Konten::orderBy('section')->get();
    $anggotaCount = Anggota::count();
    $pengurusRayon = collect([
        ['nama' => 'Muhamad Ezra Haikal Purboyo', 'keyword' => 'ezra', 'jabatan' => 'Ketua Rayon', 'jurusan' => 'Teknik Informatika', 'status' => 'Pengurus'],
        ['nama' => 'Sehan Zaki Nurmilad', 'keyword' => 'sehan', 'jabatan' => 'Sekretaris', 'jurusan' => 'Teknik Informatika', 'status' => 'Pengurus'],
        ['nama' => 'Rhealita Shani', 'keyword' => 'rhealita', 'jabatan' => 'Bendahara', 'jurusan' => 'Teknik Informatika', 'status' => 'Pengurus'],
        ['nama' => 'M. Hafiz Putra', 'keyword' => 'hafiz', 'jabatan' => 'Ketua Bidang Kaderisasi', 'jurusan' => 'Teknik Informatika', 'status' => 'Pengurus'],
    ])->map(function (array $item): object {
        $anggota = Anggota::where(function ($query) use ($item): void {
            $query->where('nama', 'like', "%{$item['nama']}%")
                ->orWhere('nama', 'like', "%{$item['keyword']}%")
                ->orWhere('status', 'Pengurus');
        })->first();

        return (object) [
            'nama' => $anggota?->nama ?? $item['nama'],
            'jabatan' => $item['jabatan'],
            'jurusan' => $anggota?->jurusan ?? $item['jurusan'],
            'status' => $anggota?->status ?? $item['status'],
            'foto_url' => $anggota?->foto_url ?? 'https://i.pravatar.cc/80?u=' . urlencode($item['nama']),
        ];
    })->values();
    $berandaSections = Konten::whereIn('section', ['home_pengurus','home_profil','home_jejak','home_last_update','struktur_pengurus'])
        ->orderBy('section')
        ->get()
        ->keyBy('section');

    return view('public.home', compact('agendas', 'arsips', 'kontens', 'berandaSections', 'anggotaCount', 'pengurusRayon'));
})->name('beranda');

use App\Http\Controllers\Admin\AnggotaController;

Route::post('/anggota', [AnggotaController::class, 'store'])->name('anggota.store');

//tampilan halaman anggota

Route::get('/calender', function () {
    $agendas = Agenda::where('tanggal', '>=', now())
        ->orderBy('tanggal')
        ->get();

    return view('anggota.agenda', compact('agendas'));
})->name('calender');

Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

require __DIR__.'/admin.php';
