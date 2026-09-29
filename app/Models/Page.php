<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'content', 'meta_title', 'meta_description',
        'meta_keywords', 'is_published'
    ];

    public function getSectionDataAttribute(): array
    {
        if (empty($this->content)) {
            return [];
        }

        if (is_array($this->content)) {
            return $this->content;
        }

        $decoded = json_decode($this->content, true);
        return is_array($decoded) ? $decoded : ['body' => $this->content];
    }

    public static function getBySlug(string $slug, ?string $defaultTitle = null): ?self
    {
        $page = static::where('slug', $slug)->first();
        if (!$page && $defaultTitle) {
            $page = static::create([
                'title' => $defaultTitle,
                'slug' => $slug,
                'is_published' => true,
            ]);
        }
        return $page;
    }
}
