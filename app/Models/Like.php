<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Like extends Model
{
    protected $table = 'likes';
    protected $primaryKey = 'id_like';

    const UPDATED_AT = null;

    protected $fillable = ['id_user', 'id_ide'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function idea(): BelongsTo
    {
        return $this->belongsTo(Idea::class, 'id_ide');
    }
}
