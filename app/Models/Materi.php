<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Materi extends Model
{
    use HasFactory;

    protected $fillable = [
        'guru_id',
        'slug',
        'judul',
        'kelas',
        'deskripsi',
        'icon',
        'color',
        'sub',
        'sections',
        'video_url',
        'videos',
        'pdf_file',
        'simulasi_key',
        'is_published',
    ];

    protected $casts = [
        'sub'          => 'array',
        'sections'     => 'array',
        'videos'       => 'array',
        'is_published' => 'boolean',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function getKelasDisplayAttribute(): string
    {
        $k = strtolower(trim((string)$this->kelas));
        return match ($k) {
            '10', 'x'   => 'Kelas X',
            '11', 'xi'  => 'Kelas XI',
            '12', 'xii' => 'Kelas XII',
            default     => 'Kelas ' . strtoupper($this->kelas),
        };
    }

    public function getKelasBadgeClassAttribute(): string
    {
        $k = strtolower(trim((string)$this->kelas));
        return match ($k) {
            '10', 'x'   => 'badge-indigo',
            '11', 'xi'  => 'badge-teal',
            '12', 'xii' => 'badge-violet',
            default     => 'badge-amber',
        };
    }

    public function getPdfUrlAttribute(): ?string
    {
        if (empty($this->pdf_file)) {
            return null;
        }

        if (Str::startsWith($this->pdf_file, ['http://', 'https://'])) {
            return $this->pdf_file;
        }

        return Storage::url($this->pdf_file);
    }

    public static function extractYoutubeId(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        $pattern = '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i';
        if (preg_match($pattern, $url, $match)) {
            return $match[1];
        }

        return null;
    }

    public function getYoutubeIdAttribute(): ?string
    {
        return self::extractYoutubeId($this->video_url);
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        if (empty($this->video_url)) {
            return null;
        }

        $ytId = $this->youtube_id;
        if ($ytId) {
            return "https://www.youtube.com/embed/{$ytId}?rel=0";
        }

        return $this->video_url;
    }

    public function getYoutubeThumbnailAttribute(): string
    {
        $ytId = $this->youtube_id;
        if ($ytId) {
            return "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg";
        }

        return 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=600&auto=format&fit=crop&q=60';
    }

    /**
     * Get normalized list of all videos (supporting multiple links)
     */
    public function getVideoListAttribute(): array
    {
        $rawVideos = $this->videos;
        $list = [];

        if (is_array($rawVideos) && !empty($rawVideos)) {
            foreach ($rawVideos as $idx => $v) {
                $url = is_array($v) ? ($v['url'] ?? '') : (string)$v;
                if (empty($url)) continue;

                $judul = is_array($v) ? ($v['judul'] ?? ('Video ' . ($idx + 1))) : ('Video ' . ($idx + 1));
                $ytId = self::extractYoutubeId($url);
                $embedUrl = $ytId ? "https://www.youtube.com/embed/{$ytId}?rel=0" : $url;
                $thumb = $ytId ? "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg" : 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=600&auto=format&fit=crop&q=60';

                $list[] = [
                    'index'      => $idx,
                    'judul'      => $judul,
                    'url'        => $url,
                    'youtube_id' => $ytId,
                    'embed_url'  => $embedUrl,
                    'thumbnail'  => $thumb,
                ];
            }
        }

        // Fallback to legacy single video_url if list is empty
        if (empty($list) && !empty($this->video_url)) {
            $ytId = $this->youtube_id;
            $list[] = [
                'index'      => 0,
                'judul'      => 'Video Pembelajaran Utama',
                'url'        => $this->video_url,
                'youtube_id' => $ytId,
                'embed_url'  => $this->youtube_embed_url,
                'thumbnail'  => $this->youtube_thumbnail,
            ];
        }

        return $list;
    }

    public function getHasVideosAttribute(): bool
    {
        return !empty($this->video_list);
    }

    /**
     * Format section content from plain text / markdown / HTML into beautiful display
     */
    public static function formatSectionContent(?string $content): string
    {
        if (empty($content)) {
            return '';
        }

        // If string already contains full HTML blocks (like seeded data), render directly
        if (preg_match('/<\s*(?:div|p|ul|ol|table|h[1-6]|blockquote)\b[^>]*>/i', $content)) {
            return $content;
        }

        // Convert natural text / markdown to clean HTML
        $text = $content;

        // Bold **text**
        $text = preg_replace('/\*\*(.*?)\*\*/s', '<strong style="color:#f1f0ff;">$1</strong>', $text);

        // Italic *text*
        $text = preg_replace('/(?<!\*)\*(?!\*)(.*?)(?<!\*)\*(?!\*)/s', '<em style="color:#c7d2fe;">$1</em>', $text);

        // Chemical arrows
        $text = str_replace(['->', '<->', '<=>'], [' → ', ' ⇄ ', ' ⇌ '], $text);

        // Split paragraphs by double newline
        $paragraphs = preg_split('/\r\n\r\n|\n\n/', $text);
        $formatted = [];

        foreach ($paragraphs as $p) {
            $p = trim($p);
            if (empty($p)) continue;

            $lines = preg_split('/\r\n|\r|\n/', $p);
            $isList = true;
            foreach ($lines as $line) {
                $trimmedLine = trim($line);
                if (!empty($trimmedLine) && !preg_match('/^(?:[-•*]|\d+\.)\s+/', $trimmedLine)) {
                    $isList = false;
                    break;
                }
            }

            if ($isList && count($lines) > 0) {
                $listItems = '';
                foreach ($lines as $line) {
                    $trimmedLine = trim($line);
                    if (empty($trimmedLine)) continue;
                    $cleanItem = preg_replace('/^(?:[-•*]|\d+\.)\s+/', '', $trimmedLine);
                    $listItems .= '<li class="mb-1">' . $cleanItem . '</li>';
                }
                $formatted[] = '<ul class="list-disc pl-5 space-y-1 my-2" style="color:#cbd5e1;">' . $listItems . '</ul>';
            } else {
                $formatted[] = '<p class="mb-3 leading-relaxed" style="color:#cbd5e1;">' . nl2br($p) . '</p>';
            }
        }

        return implode("\n", $formatted);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($materi) {
            if (empty($materi->slug)) {
                $materi->slug = Str::slug($materi->judul) . '-' . Str::random(5);
            }
        });
    }
}
