<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Collaboration extends Model
{
    protected $table = 'collaborations';
    protected $primaryKey = 'id_kolaborasi';

    const UPDATED_AT = null;

    protected $fillable = ['id_user', 'id_ide', 'pesan'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function idea(): BelongsTo
    {
        return $this->belongsTo(Idea::class, 'id_ide');
    }
}
