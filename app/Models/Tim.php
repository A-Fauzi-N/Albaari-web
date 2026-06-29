<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tim extends Model
{
    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
        'urutan',
        'is_active',
        'facebook',
        'instagram',
        'linkedin',
        'twitter',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan'    => 'integer',
    ];
}
