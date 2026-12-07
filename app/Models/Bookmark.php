<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bookmark extends Model
{
    protected $table = 'bookmarks';
    protected $primaryKey = 'id_bookmark';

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
