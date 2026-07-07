<section class="space-y-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold text-primary uppercase tracking-wider mb-1">Agenda Kegiatan</p>
                <h2 class="text-2xl font-bold text-slate-900">Agenda resmi Rayon FTKD</h2>
            </div>
            <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-sm text-slate-600">
                {{ $agendas->count() }} agenda tersedia
            </span>
        </div>
    </div>

    @if ($agendas->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-10 text-center text-slate-500">
            Belum ada agenda terbaru. Silakan cek kembali nanti.
        </div>
    @else
        <div class="grid gap-5 lg:grid-cols-2">
            @foreach ($agendas as $agenda)
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">{{ $agenda->judul }}</h3>
                            <p class="mt-2 text-sm text-slate-500">{{ $agenda->lokasi ?? 'Lokasi belum diisi' }}</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $agenda->status }}</span>
                    </div>
                    <div class="mt-5 text-sm text-slate-600 space-y-3">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-2xl bg-slate-100 text-slate-600">📅</span>
                            <span>{{ $agenda->tanggal->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-2xl bg-slate-100 text-slate-600">⏰</span>
                            <span>{{ $agenda->waktu ?: 'Waktu belum ditentukan' }}</span>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                            {{ $agenda->deskripsi ?? 'Tidak ada deskripsi tambahan untuk agenda ini.' }}
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
