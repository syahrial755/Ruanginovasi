<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $table = 'tags';
    protected $primaryKey = 'id_tag';
    public $timestamps = false;
    protected $fillable = ['nama_tag'];

    public function ideas(): BelongsToMany
    {
        return $this->belongsToMany(Idea::class, 'idea_tags', 'id_tag', 'id_ide');
    }
}
