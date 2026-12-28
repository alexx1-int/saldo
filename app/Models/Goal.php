<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Goal extends Model
{
    protected $fillable = ['name', 'current_minor', 'target_minor'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function progress(): int
    {
        return min(100, intdiv(100 * $this->current_minor, $this->target_minor));
    }
}
