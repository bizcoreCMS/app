<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicPage extends Model
{
    protected $fillable = [
        'slug',
        'navigation_label',
        'navigation_order',
        'show_in_navigation',
        'is_legal',
        'published_navigation_label',
        'published_navigation_order',
        'published_show_in_navigation',
        'draft_title',
        'draft_meta_title',
        'draft_meta_description',
        'draft_content',
        'published_title',
        'published_meta_title',
        'published_meta_description',
        'published_content',
        'published_at',
        'published_by',
        'has_unpublished_changes',
        'legal_reviewed_at',
        'legal_reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'show_in_navigation' => 'boolean',
            'is_legal' => 'boolean',
            'published_show_in_navigation' => 'boolean',
            'published_at' => 'datetime',
            'has_unpublished_changes' => 'boolean',
            'legal_reviewed_at' => 'datetime',
        ];
    }

    public function publishedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function legalReviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'legal_reviewed_by');
    }

    public function publicUrl(): string
    {
        return match ($this->slug) {
            'home' => route('public.home'),
            'plans' => route('public.plans'),
            default => route('public.pages.show', ['slug' => $this->slug]),
        };
    }
}
