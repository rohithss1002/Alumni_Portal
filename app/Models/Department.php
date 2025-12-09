<?php

namespace App\Models;

use App\Models\TenantModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Department extends Model
{
    protected $fillable = [
        'insitution_id',
        'name',
    ];

    public function institution(): BelongsTo{
        return $this->belongsTo(Institution::class);
    }
}
