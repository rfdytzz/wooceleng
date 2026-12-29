<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoalTransaction extends Model
{
    protected $guarded = [];

    use SoftDeletes;

    public function transactions (): BelongsTo {
        return $this->belongsTo(GoalTransaction::class);
    }
}
