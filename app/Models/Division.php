<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Division extends Model
{
    protected $table = 'divisions';

    protected $fillable = [
        'nama_divisi',
        'deskripsi',
        'foto',
        'urutan',
    ];

    protected static function booted(): void
    {
        // Hapus foto lama ketika foto divisi diganti.
        static::updated(function (Division $division) {
            $oldPhoto = $division->getOriginal('foto');

            if (
                $division->wasChanged('foto') &&
                $oldPhoto &&
                $oldPhoto !== $division->foto
            ) {
                Storage::disk('public')->delete($oldPhoto);
            }
        });

        // Hapus anggota melalui Eloquent agar event Member berjalan.
        static::deleting(function (Division $division) {
            $division->members()->get()->each(function (Member $member) {
                $member->delete();
            });
        });

        // Hapus foto divisi setelah data dihapus.
        static::deleted(function (Division $division) {
            if ($division->foto) {
                Storage::disk('public')->delete($division->foto);
            }
        });
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
