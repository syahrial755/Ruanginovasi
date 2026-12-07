<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;
    protected $fillable = ['nama_kategori', 'slug', 'deskripsi', 'ikon'];

    public function ideas(): HasMany
    {
        return $this->hasMany(Idea::class, 'id_kategori');
    }
}
