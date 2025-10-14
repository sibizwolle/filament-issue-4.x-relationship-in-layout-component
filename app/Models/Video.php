<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Video extends Model
{
    protected $fillable = [
        'title',
    ];

    public function metadata(): HasOne
    {
        return $this->hasOne(Metadata::class);
    }
}
