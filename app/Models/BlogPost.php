<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tags' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function imageUrl(): string
    {
        if (!$this->featured_image) {
            return asset('frontend/assets/blog-1.png');
        }
        return Str::startsWith($this->featured_image, ['http://', 'https://', '/'])
            ? asset(ltrim($this->featured_image, '/'))
            : asset('storage/' . ltrim($this->featured_image, '/'));
    }

    public function toCardArray(): array
    {
        $date = $this->published_at ?? $this->created_at ?? now();
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category ?: 'General',
            'tags' => $this->tags ?? [],
            'author_name' => $this->author_name ?: 'Admin',
            'image' => $this->imageUrl(),
            'excerpt' => $this->excerpt ?: Str::limit(strip_tags($this->content), 130),
            'views_count' => (int) $this->views_count,
            'day' => $date->format('d'),
            'month' => strtoupper($date->format('M')),
            'date_formatted' => $date->format('M d, Y'),
            'url' => route('frontend.blog.show', $this->slug),
        ];
    }
}
