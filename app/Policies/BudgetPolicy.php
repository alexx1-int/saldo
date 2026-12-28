<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\Goal;
use App\Models\Transaction;
use App\Models\User;

class BudgetPolicy
{
    public function manage(User $user, Category|Transaction|Goal $item): bool
    {
        return $item->user_id === $user->id;
    }
}
