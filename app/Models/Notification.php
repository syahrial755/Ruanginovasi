<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id_notif';

    const UPDATED_AT = null;

    protected $fillable = ['id_user', 'tipe', 'pesan', 'id_referensi'];

    protected function casts(): array
    {
        return ['is_read' => 'boolean'];
    }

    // Satu-satunya tempat pembuatan notifikasi
    public static function kirim(iterable $idPenerima, string $tipe, string $pesan, ?int $idReferensi = null): void
    {
        foreach ($idPenerima as $idUser) {
            static::create([
                'id_user' => $idUser,
                'tipe' => $tipe,
                'pesan' => $pesan,
                'id_referensi' => $idReferensi,
            ]);
        }
    }

    public static function kirimKeAdmin(string $tipe, string $pesan, ?int $idReferensi = null): void
    {
        $admin = User::where('role', 'admin')->where('is_active', true)->pluck('id_user');

        static::kirim($admin, $tipe, $pesan, $idReferensi);
    }
}
