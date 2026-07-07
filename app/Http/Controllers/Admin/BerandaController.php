<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konten;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    private array $sectionDefaults = [
        'home_pengurus' => [
            'judul' => 'Pengurus Rayon FTKD',
            'isi' => 'Kenali wajah-wajah pengurus rayon FTKD yang menggerakkan agenda dan aktivitas organisasi.',
        ],
        'home_profil' => [
            'judul' => 'Profil Pergerakan',
            'isi' => 'Profil rayon FTKD sebagai ruang kaderisasi yang dinamis, inklusif, dan solutif.',
        ],
        'home_jejak' => [
            'judul' => 'Jejak Pergerakan',
            'isi' => 'Dokumentasi aktivitas, kebersamaan, dan jejak semangat pergerakan kami.',
        ],
        'home_last_update' => [
            'judul' => 'Last Update',
            'isi' => 'Informasi terbaru dari pengurus rayon FTKD.',
        ],
        'struktur_pengurus' => [
            'judul' => 'Struktur Pengurus',
            'isi' => 'Susunan kepengurusan rayon FTKD masa khidmat terbaru.',
        ],
    ];

    public function index()
    {
        $this->ensureSections();

        $content = Konten::whereIn('section', array_keys($this->sectionDefaults))
            ->orderBy('section')
            ->get()
            ->keyBy('section');

        return view('admin.beranda.index', [
            'content' => $content,
            'sections' => $this->sectionDefaults,
        ]);
    }

    public function update(Request $request)
    {
        $this->ensureSections();

        $data = $request->validate([
            'sections' => 'required|array',
            'sections.*.judul' => 'nullable|string|max:150',
            'sections.*.isi' => 'nullable|string',
        ]);

        foreach ($data['sections'] ?? [] as $section => $values) {
            if (! array_key_exists($section, $this->sectionDefaults)) {
                continue;
            }

            Konten::updateOrCreate(
                ['section' => $section],
                [
                    'judul' => $values['judul'] ?? $this->sectionDefaults[$section]['judul'],
                    'isi' => $values['isi'] ?? $this->sectionDefaults[$section]['isi'],
                ]
            );
        }

        return redirect()->route('admin.beranda.index')->with('success', 'Konten beranda berhasil diperbarui.');
    }

    private function ensureSections(): void
    {
        foreach ($this->sectionDefaults as $section => $defaults) {
            Konten::firstOrCreate(
                ['section' => $section],
                ['judul' => $defaults['judul'], 'isi' => $defaults['isi']]
            );
        }
    }
}
