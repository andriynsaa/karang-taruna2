<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Member extends Model
{
    protected $table = 'members';

    protected $fillable = [
        'division_id',
        'nama_lengkap',
        'foto',
        'jabatan',
        'urutan',
    ];

    protected static function booted(): void
    {
        // Hapus foto lama ketika foto diganti.
        static::updated(function (Member $member) {
            $oldPhoto = $member->getOriginal('foto');

            if (
                $member->wasChanged('foto') &&
                $oldPhoto &&
                $oldPhoto !== $member->foto
            ) {
                Storage::disk('public')->delete($oldPhoto);
            }
        });

        // Hapus foto ketika data anggota dihapus.
        static::deleted(function (Member $member) {
            if ($member->foto) {
                Storage::disk('public')->delete($member->foto);
            }
        });
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
}
