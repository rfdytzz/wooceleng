<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoalTransaction extends Model
{
    protected $guarded = [];

    public function transactions (): BelongsTo {
        return $this->belongsTo(GoalTransaction::class);
    }
}
