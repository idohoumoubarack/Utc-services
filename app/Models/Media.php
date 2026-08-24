<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasImage;

class Media extends Model
{
    use HasFactory, HasImage;

    protected $table = 'media';

    protected array $imageFields = [
        'file_path' => 'media',
    ];

    protected $fillable = [
        'album_id', 'file_name', 'file_path', 'file_type',
        'mime_type', 'file_size', 'alt_text', 'caption',
        'width', 'height', 'duration', 'sort_order',
        'views_count', 'likes_count', 'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'file_size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
        'duration' => 'integer',
    ];

    public function getFilePathUrlAttribute(): string
    {
        return $this->getImageUrl('file_path', 'media');
    }

    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function isImage(): bool
    {
        return $this->file_type === 'image';
    }

    public function isVideo(): bool
    {
        return $this->file_type === 'video';
    }

    public function getFormattedSizeAttribute(): string
    {
        $size = $this->file_size;
        if ($size >= 1048576) return round($size / 1048576, 2) . ' Mo';
        if ($size >= 1024) return round($size / 1024, 2) . ' Ko';
        return $size . ' octets';
    }

    public function getFormattedDurationAttribute(): ?string
    {
        if (!$this->duration) return null;
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        return sprintf('%02d:%02d', $minutes, $seconds);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }

    protected static function booted(): void
    {
        // Extraction automatique des métadonnées avant la sauvegarde
        static::saving(function (Media $media) {
            if ($media->file_path) {
                $path = storage_path('app/public/' . $media->file_path);

                if (file_exists($path)) {
                    $media->file_name = $media->file_name ?: basename($media->file_path);
                    $media->mime_type = $media->mime_type ?: mime_content_type($path);
                    $media->file_size = $media->file_size ?: filesize($path);
                    $media->file_type = str_starts_with($media->mime_type, 'video') ? 'video' : 'image';

                    if (str_starts_with($media->mime_type, 'image')) {
                        $dimensions = @getimagesize($path);
                        if ($dimensions) {
                            $media->width = $dimensions[0];
                            $media->height = $dimensions[1];
                        }
                    }
                }
            }
        });

        // Suppression physique du fichier quand le média est supprimé
        static::deleting(function (Media $media) {
            if ($media->file_path) {
                $path = storage_path('app/public/' . $media->file_path);
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
        });
    }



}
