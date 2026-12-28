<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'type', 'limit_minor'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function isExpense(): bool
    {
        return $this->type === 'expense';
    }

    public function icon(): string
    {
        return match ($this->name) {
            'Продукты' => 'shopping-basket',
            'Транспорт' => 'bus',
            'Жильё' => 'house',
            'Отдых' => 'popcorn',
            'Кафе' => 'coffee',
            'Здоровье' => 'heart-pulse',
            'Покупки' => 'shopping-bag',
            default => $this->isExpense() ? 'wallet' : 'briefcase',
        };
    }
}
