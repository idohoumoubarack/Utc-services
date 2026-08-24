<?php

namespace App\Models\Concerns;

trait HasImage
{
    public function getImageUrl(string $field, ?string $fallbackType = null): string
    {
        $value = $this->{$field} ?? null;

        if (empty($value)) {
            return $this->getDefaultImageUrl($field, $fallbackType);
        }

        $cleanPath = ltrim($value, '/\\');

        if (str_starts_with($cleanPath, 'http://') || str_starts_with($cleanPath, 'https://')) {
            return $cleanPath;
        }

        return asset('storage/' . $cleanPath);
    }

    protected function getDefaultImageUrl(string $field, ?string $type = null): string
    {
        $imageFields = property_exists($this, 'imageFields') ? $this->imageFields : [];
        $type = $type ?? ($imageFields[$field] ?? 'default');

        return match($type) {
            'avatar' => $this->generateAvatarUrl(),
            'cover' => 'https://placehold.co/800x400/2D3E51/FDD500?text=' . urlencode($this->getDefaultCoverText()),
            'media' => 'https://placehold.co/400x300/e2e8f0/2d3e51?text=Media',
            'logo' => 'https://placehold.co/200x200/2D3E51/FDD500?text=Logo',
            default => 'https://placehold.co/400x300/e2e8f0/2d3e51?text=No+Image',
        };
    }

    protected function generateAvatarUrl(): string
    {
        $name = $this->getAvatarName();
        return 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=2D3E51&color=FDD500&size=128&bold=true&font-size=0.4';
    }

    protected function getAvatarName(): string
    {
        // ✅ CORRECTION : Vérifier si la méthode (accessor) existe, pas la propriété
        if (method_exists($this, 'getFullNameAttribute')) {
            return $this->full_name;
        }
        return $this->name ?? $this->title ?? ($this->first_name . ' ' . $this->last_name) ?? 'UTC';
    }

    protected function getDefaultCoverText(): string
    {
        return $this->title ?? $this->name ?? 'UTC';
    }
}
