<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    protected $table = 'comments';
    protected $primaryKey = 'id_komentar';

    const UPDATED_AT = null;

    protected $fillable = ['id_ide', 'id_user', 'parent_id', 'isi'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function idea(): BelongsTo
    {
        return $this->belongsTo(Idea::class, 'id_ide');
    }

    public function balasan(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }
}
