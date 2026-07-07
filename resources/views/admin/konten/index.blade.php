@extends('admin.layout')
@section('judul', 'Kelola Konten')

@section('konten')
<p class="text-sm text-slate-500 mb-6">Edit teks-teks yang tampil di halaman publik/dashboard, seperti deskripsi Pembelajaran, Visi, dan Tujuan.</p>

<section class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @foreach ($kontens as $konten)
        <div class="bg-white border border-slate-200/60 rounded-2xl shadow-sm p-6">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs font-semibold text-primary uppercase tracking-wider">{{ $konten->section }}</p>
                    <h3 class="font-bold text-slate-900">{{ $konten->judul }}</h3>
                </div>
                <a href="{{ route('admin.konten.edit', $konten) }}" class="p-2 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition"><i data-lucide="pencil" class="w-4 h-4"></i></a>
            </div>
            <p class="text-sm text-slate-500 line-clamp-3">{{ $konten->isi }}</p>
        </div>
    @endforeach
</section>
<script>lucide.createIcons();</script>
@endsection
