<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GuruMateriController extends Controller
{
    public function index()
    {
        $materis = Materi::with('guru')->latest()->get();
        return view('materi.guru.index', compact('materis'));
    }

    public function create()
    {
        return view('materi.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'          => 'required|string|max:255',
            'kelas'          => 'required|in:10,11,12,X,XI,XII',
            'deskripsi'      => 'nullable|string',
            'icon'           => 'nullable|string|max:50',
            'color'          => 'nullable|string|max:100',
            'simulasi_key'   => 'nullable|string|max:100',
            'video_url'      => 'nullable|string|max:500',
            'videos'         => 'nullable|array',
            'videos.*.judul' => 'nullable|string|max:255',
            'videos.*.url'   => 'nullable|string|max:500',
            'pdf_file'       => 'nullable|file|mimes:pdf|max:51200',
            'sub_text'       => 'nullable|string',
            'sections'       => 'nullable|array',
            'sections.*.judul' => 'required_with:sections|string',
            'sections.*.isi'   => 'required_with:sections|string',
        ]);

        // Upload PDF if present
        $pdfPath = null;
        if ($request->hasFile('pdf_file')) {
            $pdfPath = $request->file('pdf_file')->store('materi_pdf', 'public');
        }

        // Process multiple videos
        $videos = [];
        if ($request->has('videos') && is_array($request->videos)) {
            foreach ($request->videos as $idx => $v) {
                $vUrl = trim($v['url'] ?? '');
                if (!empty($vUrl)) {
                    $videos[] = [
                        'judul' => trim($v['judul'] ?? '') ?: ('Video ' . (count($videos) + 1)),
                        'url'   => $vUrl,
                    ];
                }
            }
        }

        // Primary single video fallback
        $primaryVideoUrl = !empty($videos) ? $videos[0]['url'] : ($request->video_url ?: null);

        // Parse sub-materi list
        $sub = [];
        if ($request->filled('sub_text')) {
            $lines = preg_split('/\r\n|\r|\n/', $request->sub_text);
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (!empty($trimmed)) {
                    $sub[] = ltrim($trimmed, '-•* ');
                }
            }
        }

        // Format sections
        $sections = [];
        if ($request->has('sections') && is_array($request->sections)) {
            foreach ($request->sections as $sec) {
                if (!empty(trim($sec['judul'] ?? ''))) {
                    $sections[] = [
                        'icon'  => $sec['icon'] ?? '📖',
                        'judul' => $sec['judul'],
                        'isi'   => $sec['isi'],
                    ];
                }
            }
        }

        $slug = Str::slug($request->judul);
        if (Materi::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        $materi = Materi::create([
            'guru_id'      => Auth::id(),
            'slug'         => $slug,
            'judul'        => $request->judul,
            'kelas'        => $request->kelas,
            'deskripsi'    => $request->deskripsi,
            'icon'         => $request->icon ?: '📚',
            'color'        => $request->color ?: 'from-violet-600 to-indigo-600',
            'simulasi_key' => $request->simulasi_key ?: null,
            'video_url'    => $primaryVideoUrl,
            'videos'       => $videos,
            'pdf_file'     => $pdfPath,
            'sub'          => $sub,
            'sections'     => $sections,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('guru.materi.index')
            ->with('success', 'Materi "' . $materi->judul . '" berhasil ditambahkan!');
    }

    public function edit(Materi $materi)
    {
        return view('materi.guru.edit', compact('materi'));
    }

    public function update(Request $request, Materi $materi)
    {
        $request->validate([
            'judul'          => 'required|string|max:255',
            'kelas'          => 'required|in:10,11,12,X,XI,XII',
            'deskripsi'      => 'nullable|string',
            'icon'           => 'nullable|string|max:50',
            'color'          => 'nullable|string|max:100',
            'simulasi_key'   => 'nullable|string|max:100',
            'video_url'      => 'nullable|string|max:500',
            'videos'         => 'nullable|array',
            'videos.*.judul' => 'nullable|string|max:255',
            'videos.*.url'   => 'nullable|string|max:500',
            'pdf_file'       => 'nullable|file|mimes:pdf|max:51200',
            'sub_text'       => 'nullable|string',
            'sections'       => 'nullable|array',
            'sections.*.judul' => 'required_with:sections|string',
            'sections.*.isi'   => 'required_with:sections|string',
        ]);

        // PDF file management
        $pdfPath = $materi->pdf_file;
        if ($request->hasFile('pdf_file')) {
            if ($materi->pdf_file && Storage::disk('public')->exists($materi->pdf_file)) {
                Storage::disk('public')->delete($materi->pdf_file);
            }
            $pdfPath = $request->file('pdf_file')->store('materi_pdf', 'public');
        } elseif ($request->boolean('remove_pdf')) {
            if ($materi->pdf_file && Storage::disk('public')->exists($materi->pdf_file)) {
                Storage::disk('public')->delete($materi->pdf_file);
            }
            $pdfPath = null;
        }

        // Process multiple videos
        $videos = [];
        if ($request->has('videos') && is_array($request->videos)) {
            foreach ($request->videos as $idx => $v) {
                $vUrl = trim($v['url'] ?? '');
                if (!empty($vUrl)) {
                    $videos[] = [
                        'judul' => trim($v['judul'] ?? '') ?: ('Video ' . (count($videos) + 1)),
                        'url'   => $vUrl,
                    ];
                }
            }
        }

        $primaryVideoUrl = !empty($videos) ? $videos[0]['url'] : ($request->video_url ?: null);

        $sub = [];
        if ($request->filled('sub_text')) {
            $lines = preg_split('/\r\n|\r|\n/', $request->sub_text);
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (!empty($trimmed)) {
                    $sub[] = ltrim($trimmed, '-•* ');
                }
            }
        }

        $sections = [];
        if ($request->has('sections') && is_array($request->sections)) {
            foreach ($request->sections as $sec) {
                if (!empty(trim($sec['judul'] ?? ''))) {
                    $sections[] = [
                        'icon'  => $sec['icon'] ?? '📖',
                        'judul' => $sec['judul'],
                        'isi'   => $sec['isi'],
                    ];
                }
            }
        }

        $materi->update([
            'judul'        => $request->judul,
            'kelas'        => $request->kelas,
            'deskripsi'    => $request->deskripsi,
            'icon'         => $request->icon ?: '📚',
            'color'        => $request->color ?: 'from-violet-600 to-indigo-600',
            'simulasi_key' => $request->simulasi_key ?: null,
            'video_url'    => $primaryVideoUrl,
            'videos'       => $videos,
            'pdf_file'     => $pdfPath,
            'sub'          => $sub,
            'sections'     => $sections,
            'is_published' => $request->boolean('is_published', $materi->is_published),
        ]);

        return redirect()->route('guru.materi.index')
            ->with('success', 'Materi "' . $materi->judul . '" berhasil diperbarui!');
    }

    public function destroy(Materi $materi)
    {
        $judul = $materi->judul;

        if ($materi->pdf_file && Storage::disk('public')->exists($materi->pdf_file)) {
            Storage::disk('public')->delete($materi->pdf_file);
        }

        $materi->delete();

        return redirect()->route('guru.materi.index')
            ->with('success', 'Materi "' . $judul . '" berhasil dihapus.');
    }

    public function togglePublish(Materi $materi)
    {
        $materi->update(['is_published' => !$materi->is_published]);
        $status = $materi->is_published ? 'dipublish' : 'dijadikan draft';

        return redirect()->route('guru.materi.index')
            ->with('success', "Materi berhasil $status.");
    }
}
