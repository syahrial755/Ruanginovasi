<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Idea extends Model
{
    protected $table = 'ideas';
    protected $primaryKey = 'id_ide';

    // status dan jumlah_view hanya diubah oleh sistem
    protected $fillable = ['id_kategori', 'judul', 'slug', 'deskripsi', 'gambar'];

    public const LABEL_STATUS = [
        'pending' => 'Menunggu Moderasi',
        'published' => 'Dipublikasikan',
        'rejected' => 'Ditolak',
    ];

    public const WARNA_STATUS = [
        'pending' => 'warning',
        'published' => 'success',
        'rejected' => 'danger',
    ];

    // Gambar bisa berupa file di storage atau tautan http(s)
    public function gambarLokal(): bool
    {
        return $this->gambar && ! str_starts_with($this->gambar, 'http');
    }

    public function urlGambar(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        return $this->gambarLokal() ? asset('storage/'.$this->gambar) : $this->gambar;
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_kategori');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'idea_tags', 'id_ide', 'id_tag');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class, 'id_ide');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'id_ide');
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class, 'id_ide');
    }

    public function collaborations(): HasMany
    {
        return $this->hasMany(Collaboration::class, 'id_ide');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'id_ide');
    }
}
