<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voter extends Model
{
    protected $fillable = ['voter_type', 'identity_number', 'name', 'group', 'voted_at'];

    protected $casts = ['voted_at' => 'datetime'];

    public function getTypeLabelAttribute(): string
    {
        return $this->voter_type === 'teacher' ? 'Guru' : 'Siswa';
    }

    public function getIdentityLabelAttribute(): string
    {
        return $this->voter_type === 'teacher' ? 'NIP/NUPTK/Kode Guru' : 'NISN';
    }

    public function getGroupLabelAttribute(): string
    {
        return $this->voter_type === 'teacher' ? 'Unit/Jabatan' : 'Kelas';
    }
}
