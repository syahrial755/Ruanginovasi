<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Slug
{
    // Membuat slug yang belum dipakai: judul, judul-2, judul-3, dan seterusnya
    public static function unik(string $model, string $teks, ?Model $abaikan = null): string
    {
        $dasar = Str::limit(Str::slug($teks), 100, '') ?: 'data';
        $slug = $dasar;

        for ($i = 2; $model::where('slug', $slug)->when($abaikan, fn ($q) => $q->whereKeyNot($abaikan->getKey()))->exists(); $i++) {
            $slug = "{$dasar}-{$i}";
        }

        return $slug;
    }
}
